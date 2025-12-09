<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<div class="table-responsive" id="contentApprovalsModal-{{ $deliverable->id ?? '' }}" style="display: none;">
    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-start align-items-center py-3">
            <h5 class="mb-0">Content Approvals</h5>
        </div>
        <table class="table content-approvals-table">
            <thead>
                <tr>
                    <th>Creator</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="contentApprovalsTableBody-{{ $deliverable->id }}">
                <!-- Dynamic content will be loaded here -->
            </tbody>
        </table>
    </div>
</div>

<!-- Request Changes Modal -->
<div class="modal fade" id="requestChangesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="requestChangesForm">
                <div class="modal-header">
                    <h5 class="modal-title">Request Changes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="changeFeedback" class="form-label">Feedback <span class="text-danger">*</span></label>
                        <textarea id="changeFeedback" name="feedback" class="form-control" rows="5" placeholder="Explain what changes are needed" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Request Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Content Modal -->
<div class="modal fade" id="rejectContentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="rejectContentForm">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="mdi mdi-alert-circle-outline me-2"></i>
                        Rejecting content is final. The creator will need to submit new content.
                    </div>
                    <div class="mb-3">
                        <label for="rejectFeedback" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea id="rejectFeedback" name="feedback" class="form-control" rows="5" placeholder="Explain why this content is being rejected" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Create the ContentApprovals object in the window scope
window.ContentApprovals = {
    // Global variables
    currentSubmissionId: null,
    currentDeliverableId: null,
    campaignId: null,
    submissionData: null,

    loadContentApprovals(deliverableId) {
        const tbody = document.getElementById(`contentApprovalsTableBody-${deliverableId}`);
        if (!tbody) return;

        // Show loading state
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center">
                    <div class="loading-spinner"></div> Loading content approvals...
                </td>
            </tr>
        `;

        fetch(`/content-approvals/deliverable/${deliverableId}`)
            .then(response => response.json())
            .then(data => {
                console.log('data here', data);
                if (data.success && data.contentApprovals) {
                    // Extract submissions from the new structure
                    const pendingSubmissions = Array.isArray(data.contentApprovals.pendingSubmissions) 
                        ? data.contentApprovals.pendingSubmissions : [];
                    const progressSubmissions = Array.isArray(data.contentApprovals.progressSubmissions) 
                        ? data.contentApprovals.progressSubmissions : [];
                    const completedSubmissions = Array.isArray(data.contentApprovals.completedSubmissions) 
                        ? data.contentApprovals.completedSubmissions : [];
                    const rejectedSubmissions = Array.isArray(data.contentApprovals.rejectedSubmissions) 
                        ? data.contentApprovals.rejectedSubmissions : [];
                        
                    // Combine all submissions
                    const allSubmissions = [...pendingSubmissions, ...progressSubmissions, ...completedSubmissions, ...rejectedSubmissions];

                    if (allSubmissions.length) {
                        // Just populate the table rows directly
                        tbody.innerHTML = allSubmissions.map(submission => `
                            <tr>
                                <td>${submission.creator ? submission.creator.name : 'Unknown'}</td>
                                <td>${submission.created_at ? new Date(submission.created_at).toLocaleDateString() : 'N/A'}</td>
                                <td>
                                    <span id="status-${submission.id}" class="badge ${this.getStatusBadgeClass(submission.status)}">
                                        ${this.formatStatus(submission.status)}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="window.ContentApprovals.openReviewModal(${submission.id})">
                                        <i class="mdi mdi-eye me-1"></i> Review
                                    </button>
                                </td>
                            </tr>
                        `).join('');
                    } else {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="5" class="text-center">No content submissions found</td>
                            </tr>
                        `;
                    }
                } else {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center">No content submissions available</td>
                        </tr>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-danger">Error loading content submissions</td>
                    </tr>
                `;
            });
    },

    openModal(deliverableId, deliverableName, campaignId, launchDate, launchTime) {
       
        const datePart = launchDate.split(' ')[0];
        let timePart;
        if (launchTime.includes(' ')) {
            timePart = launchTime.split(' ')[1];
        } else {
            timePart = launchTime;
        }
        
        const dateTimeString = `${datePart}T${timePart}`;
        const launchDateTime = new Date(dateTimeString);
        
        console.log('Fixed launchDateTime', launchDateTime);

        const currentTime = new Date();
        console.log('currentTime', currentTime);
        const isLate = currentTime > launchDateTime;

        if (isLate) {
            document.getElementById('lateMessageContainer').style.display = 'block';
        } else {
            document.getElementById('lateMessageContainer').style.display = 'none';
        }

        const currentSlider = document.getElementById(`contentApprovalsModal-${deliverableId}`);
        if (!currentSlider) return;

        document.querySelectorAll('[id^="contentApprovalsModal-"]').forEach(slider => {
            const otherDeliverableId = slider.id.split('-')[1];
            if (otherDeliverableId !== deliverableId && $(slider).is(':visible')) {
                this.closeSlider(otherDeliverableId);
            }
        });
        
        // If current slider is visible, close it and return
        if ($(currentSlider).is(':visible')) {
            this.closeSlider(deliverableId);
            return;
        }

        // First close other sections and remove their active states
        if (window.CreatorsList) {
            window.CreatorsList.closeAllSliders();
        }
        if (window.BudgetingList) {
            window.BudgetingList.closeAllSliders();
        }
        if (window.GuidelinesList) {
            window.GuidelinesList.closeAllSliders();
        }

        this.setActiveState(deliverableId);

        // Show current slider
        const statsElement = document.querySelector(`div[data-deliverable-id1="${deliverableId}"]`);
        if (statsElement) {
            statsElement.after(currentSlider);
            currentSlider.className = 'col-lg-9 campaign-creator-style';
            $(currentSlider).slideDown(300, () => {
                this.loadContentApprovals(deliverableId);
            });
        }
    },

    setActiveState(deliverableId) {
        document.querySelectorAll('.active-section, .active-icon').forEach(el => {
            el.classList.remove('active-section', 'active-icon');
        });

        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="contentApprovals"]`);
        if (iconContainer) {
            iconContainer.classList.add('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.add('active-icon');
            }
        }
    },
    
    closeAllSliders() {
        document.querySelectorAll('[id^="contentApprovalsModal-"]').forEach(slider => {
            const deliverableId = slider.id.split('-')[1];
            this.closeSlider(deliverableId);
        });
    },

    closeSlider(deliverableId) {
        const slider = document.getElementById(`contentApprovalsModal-${deliverableId}`);
        if (!slider) return;

        // Remove active states
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="contentApprovals"]`);
        if (iconContainer) {
            iconContainer.classList.remove('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.remove('active-icon');
            }
        }

        $(slider).slideUp(300);
    },

    // Open Content Review Modal
    openReviewModal: function(submissionId) {
        this.currentSubmissionId = submissionId;
        
        const previewContainer = document.getElementById('contentPreviewContainer');
        const captionContainer = document.getElementById('contentCaptionContainer');
        const feedbackContainer = document.getElementById('contentFeedbackInput');
        
        if (previewContainer) previewContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading content...</p></div>';
        if (captionContainer) captionContainer.textContent = 'Loading...';
        if (feedbackContainer) feedbackContainer.value = '';
        
        document.getElementById('contentReviewModalTitle').textContent = 'Review Content';
        
        const modalElement = document.getElementById('contentReviewModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        modalElement.addEventListener('shown.bs.modal', () => {
            this.loadSubmissionContent(submissionId);
        }, { once: true });
    },
    
    loadSubmissionContent: function(submissionId) {
        fetch(`/content-approvals/view/${submissionId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.submissionData = data.submission;
                    const submission = data.submission;
                    document.getElementById('contentReviewModalTitle').textContent = `Review Content - ${submission.creator?.name || 'Creator'}`;
                    
                    const previewContainer = document.getElementById('contentPreviewContainer');
                    previewContainer.innerHTML = '';
                    
                    let filePath = submission.file_path;
                    if (filePath && !filePath.startsWith('http') && !filePath.startsWith('/storage')) {
                        filePath = '/storage/' + filePath;
                    }
                    
                    const fileType = (submission.file_type || '').toLowerCase();
                    
                    if (fileType === 'photo' || fileType === 'image' || fileType === 'phototype') {
                        const img = document.createElement('img');
                        img.src = filePath;
                        img.className = 'img-fluid rounded';
                        img.alt = 'Content Preview';
                        img.onerror = function() {
                            previewContainer.innerHTML = '<div class="alert alert-warning">Image could not be loaded. Check file path.</div>';
                        };
                        previewContainer.appendChild(img);
                    } else if (fileType === 'video' || fileType === 'videotype') {
                        const videoContainer = document.createElement('div');
                        videoContainer.className = 'video-container position-relative';
                        videoContainer.style.width = '100%';
                        videoContainer.innerHTML = '<div class="text-center p-3"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading video...</p></div>';
                        previewContainer.appendChild(videoContainer);
                        
                        let videoType = 'video/mp4'; // Default
                        if (filePath.toLowerCase().endsWith('.mov')) {
                            videoType = 'video/quicktime';
                        } else if (filePath.toLowerCase().endsWith('.webm')) {
                            videoType = 'video/webm';
                        } else if (filePath.toLowerCase().endsWith('.ogg') || filePath.toLowerCase().endsWith('.ogv')) {
                            videoType = 'video/ogg';
                        }
                        
                        const video = document.createElement('video');
                        video.className = 'w-100 rounded';
                        video.controls = true;
                        video.preload = 'metadata';
                        video.style.display = 'none';
                        
                        const source = document.createElement('source');
                        source.src = filePath;
                        source.type = videoType;
                        video.appendChild(source);
                        
                        video.onloadeddata = function() {
                            videoContainer.innerHTML = '';
                            video.style.display = 'block';
                            videoContainer.appendChild(video);
                        };
                        
                        video.onerror = function() {
                            videoContainer.innerHTML = `
                                <div class="alert alert-warning">
                                    <p>Video could not be loaded. Please check the file path and format.</p>
                                    <a href="${filePath}" target="_blank" class="btn btn-sm btn-primary mt-2">
                                        Try Direct Link
                                    </a>
                                </div>
                            `;
                        };
                        
                        video.load();
                    } else if (fileType === 'text') {
                        previewContainer.innerHTML = `
                            <div class="p-3 border rounded bg-light">
                                <a href="${filePath}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-download me-1"></i> Download Text File
                                </a>
                            </div>
                        `;
                    } else {
                        previewContainer.innerHTML = `
                            <div class="alert alert-warning">
                                <p>Unknown content type: ${fileType || 'Not specified'}</p>
                                <a href="${filePath}" target="_blank" class="btn btn-sm btn-primary mt-2">
                                    Try Direct Link
                                </a>
                            </div>
                        `;
                    }
                    
                    document.getElementById('contentCaptionContainer').textContent = submission.caption || 'No caption provided';
                    document.getElementById('contentFeedbackInput').value = submission.feedback || '';
                    
                    document.getElementById('submitAction').onclick = () => {
                        const action = document.getElementById('submission_btn').value;
                        this.submitAction(action, submission.status);
                    };
                } else {
                    toastr.error('Failed to load submission details.');
                }
            })
            .catch(error => {
                console.error('Error loading submission:', error);
                toastr.error('Failed to load submission details.');
            });
    },
    
    // Submit an action (approve, request-changes, reject)
    submitAction: function(action, previousStatus = '') {
        const feedbackElement = document.getElementById('contentFeedbackInput');
        const feedback = feedbackElement ? feedbackElement.value : '';
        const statusElement = document.getElementById('submission_btn');
        const status = statusElement ? statusElement.value : action;
            
        const deliverableId = this.submissionData.deliverable_id || '';
        const creatorId = this.submissionData.creator_id || '';
            
        const contentApprovalsCount = document.getElementById('contentApprovalsCount');
        const contentApprovalStatusElement = document.getElementById(`status-${this.currentSubmissionId}`);

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Submit the action
        fetch(`/content-approvals/content/update-status/${this.currentSubmissionId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                status: status,
                feedback: feedback,
                deliverableId: deliverableId,
                creatorId: creatorId,
                submissionId: this.currentSubmissionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {

                if (contentApprovalsCount && previousStatus == 'pending') {
                    contentApprovalsCount.textContent = parseInt(contentApprovalsCount.textContent) - 1;
                }
                if(contentApprovalStatusElement) {
                    contentApprovalStatusElement.textContent = this.formatStatus(status);
                    contentApprovalStatusElement.classList.add(this.getStatusBadgeClass(status));
                }
                // Close all modals
                const modals = ['contentReviewModal', 'requestChangesModal', 'rejectContentModal'];
                modals.forEach(modalId => {
                    const modalElement = document.getElementById(modalId);
                    if (modalElement) {
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        if (modalInstance) {
                            modalInstance.hide();
                        }
                    }
                });
                
                // Show success message
                toastr.success(data.message || 'Action completed successfully');
                
                // Refresh content approvals
                this.loadContentApprovals(this.currentDeliverableId);
            } else {
                toastr.error(data.message || 'An error occurred. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error submitting action:', error);
            toastr.error('Failed to process your request. Please try again.');
        });
    },
    
    // Update Content Approvals Count
    updateContentApprovalsCount: function(deliverableId) {
        fetch(`/api/deliverables/${deliverableId}/submissions/count`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const countElement = document.getElementById(`approvalsCount-${deliverableId}`);
                    if (countElement) {
                        countElement.textContent = data.count;
                    }
                }
            })
            .catch(error => console.error('Error updating count:', error));
    },
    
    // Helper Functions
    getStatusBadgeClass: function(status) {
        switch (status) {
            case 'pending':
                return 'bg-label-warning';
            case 'approved':
                return 'bg-label-success';
            case 'changes_requested':
                return 'bg-label-danger';
            case 'rejected':
                return 'bg-label-danger';
            default:
                return 'bg-label-secondary';
        }
    },
    
    getActionBadgeClass: function(action) {
        switch (action) {
            case 'approved':
                return 'bg-success';
            case 'changes_requested':
                return 'bg-warning';
            case 'rejected':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    },
    
    formatStatus: function(status) {
        return status.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    },
    
    formatAction: function(action) {
        return action.split('_').map(this.capitalizeFirstLetter).join(' ');
    },
    
    capitalizeFirstLetter: function(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    },
    
    formatDate: function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
};

// Initialize event listeners when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Add debugging to help identify issues
    console.log('Content Approvals module initialized');
    
    // Check if the content review modal exists
    const contentReviewModal = document.getElementById('contentReviewModal');
    if (contentReviewModal) {
        console.log('Content review modal found');
    } else {
        console.error('Content review modal not found in the DOM');
    }
});
</script>

<style>
/* Add some basic styling for the content preview */
#contentPreviewContainer {
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#contentApprovalsModal-{{ $deliverable->id }} {
    display: none;
    margin-left: 12px;
    padding-left: 0px;
}

#contentPreviewContainer img {
    max-width: 100%;
    max-height: 400px;
    object-fit: contain;
}

#contentPreviewContainer video {
    max-width: 100%;
    max-height: 400px;
}

.loading-spinner {
    display: inline-block;
    width: 1.5rem;
    height: 1.5rem;
    border: 0.2em solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spinner-border .75s linear infinite;
    vertical-align: middle;
    margin-right: 0.5rem;
}

@keyframes spinner-border {
    to { transform: rotate(360deg); }
}
</style>