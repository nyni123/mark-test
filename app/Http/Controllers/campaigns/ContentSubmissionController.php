<?php

namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\ContentSubmission;
use App\Models\Deliverable;
use App\Models\ContentSubmissionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Notification;
use App\Models\CampaignsUsers;
use App\Models\User;
use App\Events\NewNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\GeneralNotificationMail;
use Postmark\Models\PostmarkMessage;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;


class ContentSubmissionController extends Controller
{
    public function creatorSubmitForm($deliverableId)
    {
        $deliverable = Deliverable::findOrfail($deliverableId);
        $submission = ContentSubmission::where('deliverable_id', $deliverableId)
        ->where('creator_id', Auth::user('campaigns_users')->id())
        ->first();

        return view('content.campaigns.creator-submit', compact('deliverable', 'submission'));
    }

    // Admin methods
    public function adminIndex($deliverableId){

        $deliverable = Deliverable::findOrFail($deliverableId);

        $pendingSubmissions = ContentSubmission::where('status', 'pending')
            ->where('deliverable_id', $deliverableId)
            ->with('deliverable', 'creator')
            ->orderBy('created_at', 'desc')
            ->get();

        $progressSubmissions = ContentSubmission::where('status', 'changes_requested')
            ->where('deliverable_id', $deliverableId)
            ->with('deliverable', 'creator')
            ->orderBy('updated_at', 'desc')
            ->get();

        $completedSubmissions = ContentSubmission::where('status', 'approved')
            ->where('deliverable_id', $deliverableId)
            ->with('deliverable', 'creator')
            ->orderBy('updated_at', 'desc')
            ->get();

        $rejectedSubmissions = ContentSubmission::where('status', 'rejected')
            ->where('deliverable_id', $deliverableId)
            ->with('deliverable', 'creator')
            ->orderBy('updated_at', 'desc')
            ->get();
            

        return response()->json([
            'success' => true,
            'contentApprovals' => [
                'pendingSubmissions' => $pendingSubmissions,
                'progressSubmissions' => $progressSubmissions,
                'completedSubmissions' => $completedSubmissions,
                'rejectedSubmissions' => $rejectedSubmissions
            ]
        ]);
    }

    public function getSubmissionDetails($submissionId){
        $submission = ContentSubmission::findOrFail($submissionId);

        return response()->json([
            'success' => true,
            'submission' => $submission
        ]);
    }

    public function submitContent_old(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file',
                'caption' => 'nullable|string',
                'deliverableId' => 'required|integer',
                'deliverableName' => 'required|string',
            ]);

            $deliverableId = $request->input('deliverableId');
            $deliverableName = $request->input('deliverableName');
            $caption = $request->input('caption', '');
            $file = $request->file('file');
            $creatorId = auth('campaigns_users')->id();
            
            $extension = strtolower($file->getClientOriginalExtension());
            $contentType = '';
            $fileTypeCategory = '';
            
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
            $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'webm', 'mkv'];
            $textExtensions = ['txt', 'pdf', 'doc', 'docx', 'rtf', 'odt'];
            
            if (in_array($extension, $imageExtensions)) {
                $contentType = 'photo';
                $fileTypeCategory = 'images';
            } elseif (in_array($extension, $videoExtensions)) {
                $contentType = 'video';
                $fileTypeCategory = 'videos';
            } elseif (in_array($extension, $textExtensions)) {
                $contentType = 'text';
                $fileTypeCategory = 'documents';
            } else {
                $mimeType = $file->getMimeType();
                if (strpos($mimeType, 'image/') === 0) {
                    $contentType = 'photo';
                    $fileTypeCategory = 'images';
                } elseif (strpos($mimeType, 'video/') === 0) {
                    $contentType = 'video';
                    $fileTypeCategory = 'videos';
                } elseif (strpos($mimeType, 'text/') === 0 || strpos($mimeType, 'application/pdf') === 0) {
                    $contentType = 'text';
                    $fileTypeCategory = 'documents';
                } else {
                    $contentType = 'other';
                    $fileTypeCategory = 'other';
                }
            }
            
            $storagePath = 'content_submissions/deliverable_' . $deliverableId . '/creator_' . $creatorId . '/' . $fileTypeCategory;
            
            $timestamp = now()->format('Ymd_His');
            $filename = Str::slug($deliverableName) . '_' . $timestamp . '.' . $extension;
            
            $filePath = $file->storeAs($storagePath, $filename, 'public');

            $contentSubmission = new ContentSubmission();
            $contentSubmission->deliverable_id = $deliverableId;
            $contentSubmission->creator_id = $creatorId;
            $contentSubmission->file_path = $filePath;
            $contentSubmission->file_type = $contentType;
            $contentSubmission->caption = $caption;
            $contentSubmission->status = 'pending';
            $contentSubmission->save();

            $contentSubmissionHistory = new ContentSubmissionHistory();
            $contentSubmissionHistory->content_submission_id = $contentSubmission->id;
            $contentSubmissionHistory->status = 'submitted';
            $contentSubmissionHistory->file_path = $filePath;
            $contentSubmissionHistory->caption = $caption;
            $contentSubmissionHistory->updated_by = $creatorId;
            $contentSubmissionHistory->updated_by_type = 'creator';
            $contentSubmissionHistory->save();

            return response()->json([
                'success' => true,
                'message' => 'Content submitted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Content submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting content: ' . $e->getMessage()
            ], 500);
        }
    }


    public function submitContent(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file',
                'caption' => 'nullable|string',
                'deliverableId' => 'required|integer',
                'deliverableName' => 'required|string',
            ]);

            $deliverableId = $request->input('deliverableId');
            $deliverableName = $request->input('deliverableName');
            $caption = $request->input('caption', '');
            $file = $request->file('file');
            $creatorId = session()->get('main_creator')->id ?? auth('campaigns_users')->id();
            
            // Check if a submission already exists for this deliverable and creator
            $existingSubmission = ContentSubmission::where('deliverable_id', $deliverableId)
                ->where('creator_id', $creatorId)
                ->first();
            
            $extension = strtolower($file->getClientOriginalExtension());
            $contentType = '';
            $fileTypeCategory = '';
            
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
            $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'webm', 'mkv'];
            $textExtensions = ['txt', 'pdf', 'doc', 'docx', 'rtf', 'odt'];
            
            if (in_array($extension, $imageExtensions)) {
                $contentType = 'photo';
                $fileTypeCategory = 'images';
            } elseif (in_array($extension, $videoExtensions)) {
                $contentType = 'video';
                $fileTypeCategory = 'videos';
            } elseif (in_array($extension, $textExtensions)) {
                $contentType = 'text';
                $fileTypeCategory = 'documents';
            } else {
                $mimeType = $file->getMimeType();
                if (strpos($mimeType, 'image/') === 0) {
                    $contentType = 'photo';
                    $fileTypeCategory = 'images';
                } elseif (strpos($mimeType, 'video/') === 0) {
                    $contentType = 'video';
                    $fileTypeCategory = 'videos';
                } elseif (strpos($mimeType, 'text/') === 0 || strpos($mimeType, 'application/pdf') === 0) {
                    $contentType = 'text';
                    $fileTypeCategory = 'documents';
                } else {
                    $contentType = 'other';
                    $fileTypeCategory = 'other';
                }
            }
            
            $storagePath = 'content_submissions/deliverable_' . $deliverableId . '/creator_' . $creatorId . '/' . $fileTypeCategory;
            
            $timestamp = now()->format('Ymd_His');
            $filename = Str::slug($deliverableName) . '_' . $timestamp . '.' . $extension;
            
            $filePath = $file->storeAs($storagePath, $filename, 'public');

            // If there's an existing submission, update it instead of creating a new one
            if ($existingSubmission) {
                
                // Update the existing submission
                $existingSubmission->file_path = $filePath;
                $existingSubmission->file_type = $contentType;
                $existingSubmission->caption = $caption;
                $existingSubmission->status = 'pending'; // Reset status to pending
                $existingSubmission->feedback = null; // Clear previous feedback
                $existingSubmission->save();
                
                $contentSubmissionId = $existingSubmission->id;
                $message = 'Content updated successfully';
            } else {
                // Create a new submission if none exists
                $newSubmission = new ContentSubmission();
                $newSubmission->deliverable_id = $deliverableId;
                $newSubmission->creator_id = $creatorId;
                $newSubmission->file_path = $filePath;
                $newSubmission->file_type = $contentType;
                $newSubmission->caption = $caption;
                $newSubmission->status = 'pending';
                $newSubmission->save();
                
                $contentSubmissionId = $newSubmission->id;
                $message = 'Content submitted successfully';
            }

            // Always create a new history record
            $contentSubmissionHistory = new ContentSubmissionHistory();
            $contentSubmissionHistory->content_submission_id = $contentSubmissionId;
            $contentSubmissionHistory->status = 'submitted'; // Use 'submitted' for both new and resubmissions
            $contentSubmissionHistory->file_path = $filePath;
            $contentSubmissionHistory->caption = $caption;
            $contentSubmissionHistory->updated_by = $creatorId;
            $contentSubmissionHistory->updated_by_type = 'creator';
            $contentSubmissionHistory->save();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            \Log::error('Content submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting content: ' . $e->getMessage()
            ], 500);
        }
    }

    public function contentUpdateStatus(Request $request)
    {
        try {
            $request->validate([
                'submissionId' => 'required|integer',
                'status' => 'required|string',
                'feedback' => 'nullable|string',
                'deliverableId' => 'required|integer',
                'creatorId' => 'required|integer',
            ]);

            $adminId = Auth::user()->id;

            $submissionId = $request->input('submissionId');
            $status = $request->input('status');
            $feedback = $request->input('feedback');
            $deliverableId = $request->input('deliverableId');
            $creatorId = $request->input('creatorId');

            // Find the submission
            $submission = ContentSubmission::findOrFail($submissionId);
            
            // Only update the status and feedback, preserve other data
            $submission->status = $status;
            $submission->feedback = $feedback;
            $submission->save();

            // Create history record
            $contentSubmissionHistory = new ContentSubmissionHistory();
            $contentSubmissionHistory->content_submission_id = $submissionId;
            $contentSubmissionHistory->status = $status;
            $contentSubmissionHistory->feedback = $feedback;
            $contentSubmissionHistory->file_path = $submission->file_path; // Preserve file path
            $contentSubmissionHistory->caption = $submission->caption; // Preserve caption
            $contentSubmissionHistory->updated_by = $adminId;
            $contentSubmissionHistory->updated_by_type = 'admin';
            $contentSubmissionHistory->save();

            return response()->json([
                'success' => true,
                'message' => 'Content status updated successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Content submission status update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating content status: ' . $e->getMessage()
            ], 500);
        }
    }


    public function notifyAdminContentSubmission(Request $request)
    {
        try {
            $request->validate([
                'deliverable_id' => 'required|integer',
                'deliverable_name' => 'required|string',
            ]);

            $deliverableId = $request->input('deliverable_id');
            $deliverableName = $request->input('deliverable_name');
            $campaignId = $request->input('campaign_id');
            $deliverable = Deliverable::findOrFail($deliverableId);
            
            $creatorId = session()->get('main_creator')->id ?? auth('campaigns_users')->id();
            $creator = CampaignsUsers::findOrFail($creatorId);
            
            $admin = User::where('id', $creator->created_by)->first();
            
            if ($admin) {
                $notification = Notification::create([
                    'recipient_id' => $admin->id,
                    'recipient_type' => 'admin',
                    'sender_id' => $creatorId,
                    'sender_type' => 'creator',
                    'type' => 'content_submission',
                    'title' => $creator->name,
                    'message' => $creator->name . ' has submitted content for deliverable: ' . $deliverableName,
                    'link' => '/campaigns/edit/' . $campaignId,
                    'data' => [
                        'deliverable_id' => $deliverableId,
                        'campaign_id' => $campaignId,
                        'creator_id' => $creatorId,
                        'creator_name' => $creator->name
                    ],
                    'is_read' => false
                ]);
                
                // Broadcast the notification
                event(new NewNotification($notification));
            }

            // First email to admin
            try {
                Mail::to($admin->email)->send(new GeneralNotificationMail(
                    'New Content Submitted',
                    'emails.content_submitted',
                    [
                        'creatorName' => $creator->name,
                        'deliverableName' => $deliverableName,
                        'campaignId' => $campaignId,
                    ]
                ));
            } catch (\Exception $e) {
                \Log::error('Failed to send admin notification email', [
                    'error' => $e->getMessage(),
                    'admin_email' => 'alex@creatorspilot.com',
                    'creator_name' => $creator->name,
                    'deliverable' => $deliverableName
                ]);
                // Continue execution without throwing the error
            }

            $creatorNotification = Notification::create([
                'recipient_id' => $creatorId,
                'recipient_type' => 'creator',
                'sender_id' => null,
                'sender_type' => 'system',
                'type' => 'content_submission_confirmation',
                'title' => 'Content Submitted Successfully',
                'message' => 'Your content for "' . $deliverableName . '" has been submitted and is pending review.',
                'link' => '/creator/dashboard',
                'data' => [
                    'deliverable_id' => $deliverableId,
                    'deliverable_name' => $deliverableName
                ],
                'is_read' => false
            ]);

            // Second email to creator
            try {
                Mail::to($creator->email)->send(new GeneralNotificationMail(
                    'Content Submitted Successfully',
                    'emails.content_submitted_confirmation',
                    [
                        'name' => $creator->name,
                        'deliverableName' => $deliverableName,
                    ]
                ));
            } catch (\Exception $e) {
                \Log::error('Failed to send creator confirmation email', [
                    'error' => $e->getMessage(),
                    'creator_email' => $creator->email,
                    'creator_name' => $creator->name,
                    'deliverable' => $deliverableName
                ]);
                // Continue execution without throwing the error
            }
            
            // Broadcast the confirmation notification
            event(new NewNotification($creatorNotification));
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Notification error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}