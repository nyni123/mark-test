<div class="modal fade" id="contentSubmissionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Content for <span id="deliverableTitle"></span></h5>
                <button type="button" class="btn-close" onclick="closeSubmissionModal()"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="deliverableId" value="">

                <div class="mb-3">
                    <label class="form-label">Upload Media</label>
                    <div class="card">
                        <div class="card-body text-center p-4">
                            <div class="dropzone-wrapper mb-2">
                                <div class="dropzone-desc">
                                    <i class="mdi mdi-cloud-upload-outline mdi-36px mb-2"></i>
                                    <p>[Select File] or Drag & Drop</p>
                                    <p class="text-muted small">
                                        Supported formats: JPG, PNG, MP4, MOV<br>
                                        Maximum file size: 100MB
                                    </p>
                                </div>
                                <input type="file" class="dropzone" id="contentFile">
                            </div>
                            <div class="text-danger mt-1 d-none" id="fileError">
                                <small><i class="bi bi-exclamation-circle-fill me-1"></i> Please upload a file.</small>
                            </div>
                            <div id="preview-container" class="d-none mt-3">
                                <div class="position-relative">
                                    <img id="preview-image" class="img-fluid rounded" src="" alt="Preview">
                                    <button type="button" class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2" id="remove-preview">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Caption + Notes</label>
                    <textarea class="form-control" id="contentCaption" rows="3" placeholder="Enter a caption for your content..."></textarea>
                </div>
            </div>
            <div id="otherError" class="alert alert-danger text-center d-none" role="alert"></div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSubmissionModal()">Discard</button>
                <button type="button" class="btn btn-primary" id="submitContentBtn" onclick="submitContent()">Submit</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="mdi mdi-information-outline me-1"></i>
                    <span id="viewDetailsTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card mb-3 border-0 bg-light-subtle">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">
                            <i class="mdi mdi-file-document-outline me-1"></i> 
                            Deliverable Overview
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Launch Date</div>
                                <div id="viewDetailsLaunchDate" class="fw-medium"></div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Launch Time</div>
                                <div id="viewDetailsLaunchTime" class="fw-medium"></div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">
                            <i class="mdi mdi-check-circle-outline me-1"></i> 
                            Guidelines
                        </h6>
                        <ul class="ps-3 mb-0" id="viewDetailsGuidelines"></ul>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">
                            <i class="mdi mdi-currency-usd me-1"></i> 
                            Budget Information
                        </h6>
                        <div id="viewDetailsBudgets" class="ps-2"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i> Close
                </button>

                    <!-- <button type="button" class="btn btn-primary" onclick="openContentSubmissionModal(currentDeliverableId)">
                        <i class="mdi mdi-upload me-1"></i> Submit Content
                    </button> -->
                    
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="viewFileModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content rounded-4 shadow-sm">
            <div class="modal-header bg-white border-bottom">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="mdi mdi-folder-multiple-image text-primary fs-4"></i>
                    <span id="viewFileTitle" class="fw-semibold"></span>
                </h5>
                <button type="button" class="btn-close" onclick="closeViewFileModal()" aria-label="Close"></button>
            </div>

            <div class="modal-body bg-light p-4 overflow-auto" style="flex: 1 1 auto;">
                <div id="viewFileContent" class="rounded overflow-hidden w-100 h-100">
                    <!-- Dynamic content injected here -->
                </div>
            </div>

            <div class="modal-footer bg-white border-top d-flex justify-content-end mt-3">
                <button type="button" class="btn btn-secondary" onclick="closeViewFileModal()">
                    <i class="mdi mdi-close me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDeliverableData = null;
let currentDeliverableId = null;
let currentCampaignId = null;
function fetchDeliverableDetails(deliverableId, callback) {
    currentDeliverableId = deliverableId;
    
    fetch('/deliverables/details/'+deliverableId)
    .then(response => response.json())
    .then(data => {
        if(data.success){
            currentDeliverableData = data.deliverable;
            currentCampaignId = data.deliverable.campaign_id;
            callback(data.deliverable);
        } else {
            console.error('Error:', data.message);
            toastr.error('Error loading deliverable details');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('Error loading deliverable details');
    });
}

function openContentSubmissionModal(deliverableId) {

    event.preventDefault();
    event.stopPropagation();
    
    fetchDeliverableDetails(deliverableId, function(deliverable) {
        const deliverableGuidelinesHtml = deliverable.deliverable_guidelines.map(guideline => 
            `<li>${guideline.details}</li>`).join('');
        
        document.getElementById('deliverableTitle').innerHTML = deliverable.name;
        document.getElementById('deliverableId').value = deliverableId;
        document.querySelector('.dropzone-wrapper').style.borderColor = '';
        document.getElementById('fileError').classList.add('d-none');
        document.getElementById('otherError').classList.add('d-none');

        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modalEl => {
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        });
        
        const modal = new bootstrap.Modal(document.getElementById('contentSubmissionModal'));
        modal.show();
      
    });
}

function openViewDetailsModal(deliverableId) {
    event.preventDefault();
    event.stopPropagation();

    const currentDeliverableId = deliverableId;
    
    fetchDeliverableDetails(deliverableId, function(deliverable) {
        document.getElementById('viewDetailsTitle').textContent = deliverable.name;
        
        console.log('here is the deliverable', deliverable);
        const launchDate = new Date(deliverable.launch_date);
        const formattedDate = launchDate.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        document.getElementById('viewDetailsLaunchDate').textContent = formattedDate;
        document.getElementById('viewDetailsLaunchTime').textContent = deliverable.launch_time;
        
        const guidelinesHtml = deliverable.deliverable_guidelines.map(guideline => {
            let icon = 'mdi-information-outline';
            if (guideline.type === 'requirement') {
                icon = 'mdi-alert-circle-outline';
            }
            return `<li class="mb-2">
                <i class="mdi ${icon} text-primary me-1"></i>
                ${guideline.details}
                ${guideline.file ? `
                    <a href="javascript:void(0)" 
                        onclick="openViewFileModal({
                            name: '${guideline.file}',
                            url: '${guideline.file}',
                            type: '${guideline.file_type}',
                            details: '${guideline.details}'
                        })">
                        <i class="mdi mdi-eye me-1"></i>View File
                    </a>` : ''}
            </li>`;
        }).join('');
        
        document.getElementById('viewDetailsGuidelines').innerHTML = guidelinesHtml || '<p class="text-muted">No guidelines available</p>';
        
        let budgetsHtml = '<p class="text-muted">No budget information available</p>';
        
        if (deliverable.deliverable_budgets && Array.isArray(deliverable.deliverable_budgets) && deliverable.deliverable_budgets.length > 0) {
            budgetsHtml = deliverable.deliverable_budgets.map(budget => 
                `<div class="mb-3 d-flex align-items-center">
                    <div>
                        <div class="text-primary fw-semibold">$${budget.price}</div>
                    </div>
                </div>`
            ).join('');
        }
        
        document.getElementById('viewDetailsBudgets').innerHTML = budgetsHtml;
        
        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modalEl => {
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        });
        
        const modal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
        modal.show();
    });
}

function submitContent() {
    const fileInput = document.getElementById('contentFile');
    const caption = document.getElementById('contentCaption').value;
    const fileError = document.getElementById('fileError');
    const otherError = document.getElementById('otherError');
    const dropzoneWrapper = document.querySelector('.dropzone-wrapper');

    const submitContentBtn = document.getElementById('submitContentBtn');
    const deliverableId = document.getElementById('deliverableId').value;
    const deliverableName = document.getElementById('deliverableTitle').innerHTML;
    const contentSubmissionBtn = document.querySelectorAll(`.contentSubmissionBtn-${deliverableId}`);
    const previewContainer = document.getElementById('preview-container');
    const captionInput = document.getElementById('contentCaption');

    const file = fileInput.files[0];

    fileError.classList.add('d-none');
    otherError.classList.add('d-none');
    dropzoneWrapper.style.borderColor = '';

    if (!file) {
        fileError.classList.remove('d-none');
        dropzoneWrapper.style.borderColor = 'red';
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const formData = new FormData();
    formData.append('file', file);
    formData.append('caption', caption);
    formData.append('deliverableId', deliverableId);
    formData.append('deliverableName', deliverableName);
    formData.append('_token', csrfToken);

    submitContentBtn.disabled = true;
    submitContentBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Submitting...';
    startLoader();

    fetch('/creator/submit-content', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            
            if (contentSubmissionBtn && contentSubmissionBtn.length > 0) {
                contentSubmissionBtn.forEach(btn => {
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="mdi mdi-check-circle me-1"></i> Submitted';
                });
                
                localStorage.setItem(`content_submitted_${deliverableId}`, 'true');
            }
            
            sendNotificationToAdmin(deliverableId, deliverableName);

            toastr.success('Content submitted successfully!');

            const modalElement = document.getElementById('contentSubmissionModal');
            if (modalElement) {
                const modal = bootstrap.Modal.getInstance(modalElement);
                modal.hide();
            }
        } else {
            throw new Error(data.message || 'An unknown error occurred.');
        }
    })
    .catch(error => {
        console.error('Submission error:', error);
        otherError.textContent = 'There was an error submitting your content. Please try again later.';
        otherError.classList.remove('d-none');
    })
    .finally(() => {
        submitContentBtn.disabled = false;
        submitContentBtn.innerHTML = 'Submit';
        finishLoader();
        dropzoneWrapper.style.borderColor = '';
    });
}


function sendNotificationToAdmin(deliverableId, deliverableName) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const notificationData = {
        deliverable_id: deliverableId,
        deliverable_name: deliverableName,
        campaign_id: currentCampaignId,
        _token: csrfToken
    };
    
    fetch('/creator/notify-admin-content-submission', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(notificationData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Admin notification sent successfully');
        } else {
            console.warn('Admin notification could not be sent:', data.message);
        }
    })
    .catch(error => {
        console.error('Error sending admin notification:', error);
    });
}

function closeSubmissionModal() {
    const modalElement = document.getElementById('contentSubmissionModal');
    const previewContainer = document.getElementById('preview-container');
    const contentFile = document.getElementById('contentFile');
    const caption = document.getElementById('contentCaption');

    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
    }

    if (previewContainer) {
        previewContainer.innerHTML = '';
        previewContainer.classList.add('d-none');
    }

    if (contentFile) {
        contentFile.value = '';
    }

    if (caption) {
        caption.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const contentFile = document.getElementById('contentFile');
    const previewContainer = document.getElementById('preview-container');
    const previewImage = document.getElementById('preview-image');
    const removePreview = document.getElementById('remove-preview');
    
    if (contentFile) {
        contentFile.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const fileType = file.type.split('/')[0];
            if (fileType !== 'image' && fileType !== 'video') {
                toastr.error('Please upload an image or video file');
                return;
            }
            if (file.size > 200 * 1024 * 1024) {
                toastr.error('File size exceeds 200MB limit');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                previewContainer.innerHTML = '';
                
                if (fileType === 'image') {
                    const img = document.createElement('img');
                    img.id = 'preview-image';
                    img.className = 'img-fluid rounded';
                    img.src = event.target.result;
                    img.alt = 'Preview';
                    
                    const previewWrapper = document.createElement('div');
                    previewWrapper.className = 'position-relative';
                    previewWrapper.appendChild(img);
                    
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2';
                    removeBtn.id = 'remove-preview';
                    removeBtn.innerHTML = '<i class="mdi mdi-close"></i>';
                    removeBtn.addEventListener('click', removePreviewFile);
                    
                    previewWrapper.appendChild(removeBtn);
                    previewContainer.appendChild(previewWrapper);
                } else if (fileType === 'video') {
                    const video = document.createElement('video');
                    video.id = 'preview-video';
                    video.className = 'img-fluid rounded';
                    video.src = event.target.result;
                    video.controls = true;
                    video.autoplay = false;
                    video.muted = true;
                    
                    const previewWrapper = document.createElement('div');
                    previewWrapper.className = 'position-relative';
                    previewWrapper.appendChild(video);
                    
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2';
                    removeBtn.id = 'remove-preview';
                    removeBtn.innerHTML = '<i class="mdi mdi-close"></i>';
                    removeBtn.addEventListener('click', removePreviewFile);
                    
                    previewWrapper.appendChild(removeBtn);
                    previewContainer.appendChild(previewWrapper);
                }
                
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
    
    function removePreviewFile() {
        previewContainer.classList.add('d-none');
        previewContainer.innerHTML = '';
        contentFile.value = '';
    }

    if (removePreview) {
        removePreview.addEventListener('click', removePreviewFile);
    }

});
</script>

<style>
.dropzone-wrapper {
    border: 2px dashed #ccc;
    border-radius: 5px;
    padding: 25px;
    cursor: pointer;
    transition: all 0.3s;
}

.dropzone-wrapper:hover {
    border-color: #6f42c1;
    background-color: rgba(111, 66, 193, 0.05);
}

.dropzone {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.dropzone-desc {
    color: #6c757d;
}

#preview-container {
    max-width: 450px;
    margin: 0 auto;
}

#preview-image {
    max-height: 250px;
    object-fit: contain;
}

@media (max-width: 576px) {
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .dropzone-wrapper {
        padding: 15px;
    }
    
    .modal-body {
        padding: 1rem;
    }
}

.bg-light-subtle {
    background-color: rgba(0,0,0,0.02);
}

#viewDetailsGuidelines li {
    position: relative;
    padding-left: 5px;
}

.modal-header {
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

.modal-footer {
    border-top: 1px solid rgba(0,0,0,0.1);
}

.card {
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: all 0.2s ease;
}

.card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
</style>
