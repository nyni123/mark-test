<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<div class="table-responsive" id="guidelinesModal-{{ $deliverable->id ?? '' }}" style="display: none;">
    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Content Guidelines</h5>
            <button class="btn btn-warning btn-sm rounded-circle" 
                onclick="window.GuidelinesList.showAddModal({{ $deliverable->id }})" 
                style="width: 32px; height: 32px; padding: 0;">
                <i class="mdi mdi-plus" style="font-size: 18px;"></i>
            </button>
        </div>
        <table class="table guidelines-table">
            <tbody id="guidelinesTableBody-{{ $deliverable->id }}">
                <!-- Dynamic content will be loaded here -->
            </tbody>
        </table>
    </div>
</div>

<style>
.guidelines-slider {
    background: #fff;
    border-top: 1px solid #eee;
    width: 100%;
    padding: 0;
}

#guidelinesModal-{{ $deliverable->id }} {
    display: none;
    margin-left: 12px;
    padding-left: 0px;
}

.guidelines-table {
    margin-bottom: 0;
    width: 100%;
}

.card {
    margin: 0;
    padding: 0;
    width: 100%;
}

/* Remove any extra padding from table cells */
.guidelines-table td, 
.guidelines-table th {
    padding: 12px 15px;
}

.loading-spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 5px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Add these specific badge styles */
.badge.guideline {
    background-color: #ffefd5;
    color: orange;
    border-radius: 4px;
    padding: 5px 10px;
    font-weight: normal;
}

.badge.requirement {
    background-color: orange;
    color: #ffefd5;
    border-radius: 4px;
    padding: 5px 10px;
    font-weight: normal;
}

.form-control, .form-select {
    padding: 0.375rem 0.75rem;
    font-size: 0.9375rem;
    font-weight: 400;
    line-height: 1.53;
    border: 1px solid #d9dee3;
    border-radius: 0.375rem;
}

.form-select {
    min-width: 130px;
}

.gap-2 {
    gap: 0.5rem!important;
}

.dropdown-menu {
    z-index: 1050;
    position: absolute;
}

.dropdown {
    position: relative;
}

.dropdown-menu-end {
    right: 0;
    left: auto;
    transform-origin: top right;
}
</style>


<style>
/* Existing styles ... */

.guidelines-slider {
    background: #fff;
    border-top: 1px solid #eee;
    width: 100%;
    padding: 0;
}

/* Add these new styles */
.deliverable-icon {
    transition: all 0.3s ease;
}

.active-icon {
    color: #696cff !important;
}

.active-section {
    background-color: rgba(105, 108, 255, 0.08);
    border-radius: 8px;
    padding: 8px;
}

.d-flex[data-icon-type] {
    transition: all 0.3s ease;
    padding: 8px;
    border-radius: 8px;
}

.d-flex[data-icon-type]:hover {
    background-color: rgba(105, 108, 255, 0.04);
}


.guidelines-table {
    margin-bottom: 0;
    width: 100%;
    background: white;
}

/* Style for the active state indicator */
.table-section-active {
    position: relative;
}

.table-section-active::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 0;
    right: 0;
    height: 3px;
    background-color: #696cff;
    border-radius: 3px;
}

/* Style for the guidelines header when active */
.active-guidelines .card-header {
    background-color: rgba(105, 108, 255, 0.04);
}

/* Animation for opening/closing */
.guidelines-animation {
    transition: all 0.3s ease-in-out;
}
</style>


<script>
window.GuidelinesList = {
    init() {
       
        this.setupEventListeners();
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut",
            "positionClass": "toast-bottom-left"
        };
    },

    setupEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            this.initializeSliders();
        });
    },

    initializeSliders() {
        document.querySelectorAll('[id^="guidelinesModal-"]').forEach(slider => {
            slider.classList.add('guidelines-slider');
        });
    },

    showGuidelineModal(deliverableId, guidelineId = null) {
        const modal = document.getElementById('addGuidelineModal'); // Remove window.parent
        if (!modal) {
            console.error('Modal not found');
            return;
        }

        // Store IDs
        document.getElementById('currentDeliverableId').value = deliverableId;
        document.getElementById('currentGuidelineId').value = guidelineId || '';
        document.getElementById('removeExistingFile').value = '0';
        document.getElementById('contentFile').value = '';
        document.getElementById('preview-container').innerHTML = '';
        document.getElementById('guidelineErrorAlert').style.display = 'none';
        // Update modal title
        const modalTitle = document.getElementById('guidelineModalTitle');
        modalTitle.textContent = guidelineId ? 'Edit Guideline/Requirement' : 'Add New Guideline/Requirement';

        document.querySelectorAll('.guideline-creator-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });

        if (guidelineId) {
            // Fetch existing guideline data
            fetch(`/deliverables-guidelines/guidelines/${guidelineId}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const details = document.getElementById('newGuidelineDetails');
                    const type = document.getElementById('newGuidelineType');
                    details.value = data.guideline.details || '';
                    type.value = data.guideline.type || 'guideline';
                    
                    // Check the appropriate creator checkboxes
                    if (data.guideline.creators && data.guideline.creators.length > 0) {
                        const creatorIds = data.guideline.creators.map(creator => creator.id);
                        
                        document.querySelectorAll('.guideline-creator-checkbox').forEach(checkbox => {
                            const creatorId = parseInt(checkbox.dataset.creatorId);
                            checkbox.checked = creatorIds.includes(creatorId);
                        });
                    }
                    const previewContainer = document.getElementById('preview-container');
                    const removePreviewBtn = document.getElementById('remove-preview');

                    previewContainer.innerHTML = '';

                    if (data.guideline.file) {
                        const fileUrl = `/storage/${data.guideline.file}`;
                        const extension = fileUrl.split('.').pop().toLowerCase();

                        let previewHtml = '';

                        if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
                            previewHtml = `
                                <div class="position-relative">
                                    <img src="${fileUrl}" class="img-fluid rounded" alt="Preview">
                                    <button type="button" class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2" id="remove-preview">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            `;
                        } else if (['mp4', 'mov'].includes(extension)) {
                            previewHtml = `
                                <div class="position-relative">
                                    <video controls class="img-fluid rounded">
                                        <source src="${fileUrl}" type="video/${extension}">
                                        Your browser does not support the video tag.
                                    </video>
                                    <button type="button" class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2" id="remove-preview">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            `;
                        } else if (extension === 'pdf') {
                            previewHtml = `
                                <div class="position-relative">
                                    <object data="${fileUrl}" type="application/pdf" class="w-100 rounded border" style="height: 400px;">
                                        <p class="text-center mt-2 text-danger">
                                            Your browser does not support PDF preview. 
                                            <a href="${fileUrl}" target="_blank" class="text-primary">Download PDF</a>
                                        </p>
                                    </object>
                                    <button type="button" class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-2" id="remove-preview">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            `;
                        }

                        previewContainer.innerHTML = previewHtml;

                        previewContainer.classList.remove('d-none');

                        document.getElementById('remove-preview').addEventListener('click', function() {
                            previewContainer.classList.add('d-none');
                            previewContainer.innerHTML = '';
                            document.getElementById('contentFile').value = '';

                            const removeExistingFile = document.getElementById('removeExistingFile');
                            console.log('removeExistingFile here');
                            if (removeExistingFile) {
                                removeExistingFile.value = '1';
                            }

                        });
                    }
                } else {
                    toastr.error('Error loading guideline data');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('Error loading guideline data');
            });
        } else {
            // Clear form for new guideline
            document.getElementById('newGuidelineDetails').value = '';
            document.getElementById('newGuidelineType').value = 'guideline';
        }

        // Show modal
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();

        // Update save button click handler
        const saveBtn = document.getElementById('saveGuidelineBtn');
        saveBtn.onclick = () => this.saveGuideline();
    },

    showAddModal(deliverableId) {
        this.showGuidelineModal(deliverableId);
    },

    showEditModal(deliverableId, guidelineId) {
        this.showGuidelineModal(deliverableId, guidelineId);
    },

    saveGuideline() {
        const errorAlert = document.getElementById('guidelineErrorAlert');
        errorAlert.style.display = 'none';
        errorAlert.textContent = '';
        
        startLoader();
        const saveBtn = document.getElementById('saveGuidelineBtn');
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Submitting...';

        const modal = document.getElementById('addGuidelineModal');
        const deliverableId = document.getElementById('currentDeliverableId').value;
        const guidelineId = document.getElementById('currentGuidelineId').value;
        const details = document.getElementById('newGuidelineDetails').value;
        const type = document.getElementById('newGuidelineType').value;
        const selectedCreators = document.querySelectorAll('.guideline-creator-checkbox:checked');
        const creatorIds = Array.from(selectedCreators).map(checkbox => checkbox.dataset.creatorId);
        const file = document.getElementById('contentFile').files[0];
        const removeExistingFile = document.getElementById('removeExistingFile').value === '1';

        const test = document.getElementById('removeExistingFile').value;
        let hasError = false;

        if (!details.trim() && !file) {
            errorAlert.textContent = 'Please enter details or upload a file';
            errorAlert.style.display = 'block';
            hasError = true;
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save';
            finishLoader();
            return;
        }

        console.log('file', file);
        const formData = new FormData();
        formData.append('deliverable_id', deliverableId);
        formData.append('details', details);
        formData.append('type', type);
        creatorIds.forEach(id => formData.append('creator_ids[]', id));

        if (file) {
            formData.append('file', file);
        } else if (removeExistingFile && guidelineId) {
            console.log('remove_file');
            formData.append('remove_file', true);
        }

        const url = guidelineId 
            ? `/deliverables-guidelines/update/${guidelineId}`
            : '/deliverables-guidelines/store';

        const method = guidelineId ? 'POST' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hide modal
                const bootstrapModal = bootstrap.Modal.getInstance(modal);
                bootstrapModal.hide();

                
              if(!guidelineId){
                // Update all instances of the guidelines count in parent window
                const guidelinesCountElements = window.parent.document.querySelectorAll(`[data-deliverable-id="${deliverableId}"] h5.mb-0`);
                guidelinesCountElements.forEach(element => {
                    if (element.closest('.d-flex')?.querySelector('.small.mb-1')?.textContent.includes('Content Guidelines')) {
                        const currentCount = parseInt(element.textContent) || 0;
                        element.textContent = currentCount + 1;
                    }
                });

                // Update the parent window's data without refreshing the entire list
                if (window.parent && typeof window.parent.updateDeliverableStats === 'function') {
                    const newCount = parseInt(guidelinesCountElements[0]?.textContent) || 0;
                    window.parent.updateDeliverableStats(deliverableId, {
                        guidelinesCount: newCount
                    });
                }
              }

                // Update UI
                this.loadGuidelines(deliverableId);
                toastr.success(guidelineId ? 'Guideline updated successfully' : 'Guideline added successfully');
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save';
                finishLoader();
            } else {
                errorAlert.textContent = data.message || 'Error saving guideline';
                errorAlert.style.display = 'block';
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Save';
                finishLoader();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            errorAlert.textContent = 'Error saving guideline';
            errorAlert.style.display = 'block';
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save';
            finishLoader();
        });
    },

    deleteGuideline(guidelineId, deliverableId) {
        fetch(`/deliverables-guidelines/${guidelineId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update all instances of the guidelines count
                const guidelinesCountElements = document.querySelectorAll(`[data-deliverable-id="${deliverableId}"] h5.mb-0`);
                guidelinesCountElements.forEach(element => {
                    if (element.closest('.d-flex')?.querySelector('.small.mb-1')?.textContent.includes('Content Guidelines')) {
                        const currentCount = parseInt(element.textContent) || 0;
                        element.textContent = Math.max(0, currentCount - 1);
                    }
                });

                // Refresh only the guidelines list
                this.loadGuidelines(deliverableId);

                // Update the parent window's data without refreshing the entire list
                if (window.parent && typeof window.parent.updateDeliverableStats === 'function') {
                    const newCount = parseInt(guidelinesCountElements[0]?.textContent) || 0;
                    window.parent.updateDeliverableStats(deliverableId, {
                        guidelinesCount: newCount
                    });
                }

                // Close the modal
                const modalElement = document.getElementById(`deleteGuidelineModal`);
                if (modalElement) {
                    const modalInstance = bootstrap.Modal.getInstance(modalElement);
                    modalInstance?.hide();
                }

                toastr.success('Guideline deleted successfully');
            } else {
                toastr.error(data.message || 'Error deleting guideline');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('Error deleting guideline');
        });
    },

    loadGuidelines(deliverableId) {
        const tbody = document.getElementById(`guidelinesTableBody-${deliverableId}`);
        if (!tbody) return;

        // Show loading state
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="text-center">
                    <div class="loading-spinner"></div> Loading guidelines...
                </td>
            </tr>
        `;

        fetch(`/deliverables-guidelines/${deliverableId}/guidelines`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.guidelines) {
                    const guidelines = data.guidelines.filter(g => g.type === 'guideline');
                    const requirements = data.guidelines.filter(g => g.type === 'requirement');

                    tbody.innerHTML = `
                        <div class="card h-100">
                            <div class="card-body row g-2">
                                <!-- Guidelines Section -->
                                <div class="col-12 col-md-6 card-separator pe-0 pe-md-3" style="max-height: 300px; min-height: 200px; overflow-y: auto; position: relative; scrollbar-width: thin;">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 position-sticky" style="top: 0; background: white; z-index: 1; padding: 10px 0;">
                                        <h5 class="m-0 me-2">Guidelines</h5>
                                    </div>
                                    <div class="pt-2">
                                        <ul class="p-0 m-0">
                                            ${guidelines.length ? guidelines.map(guideline => `
                                                <li class="d-flex mb-4 align-items-center pb-2" data-guideline-id="${guideline.id}">
                                                    <div class="flex-shrink-0 me-3">
                                                        <i class="mdi mdi-file-document-outline text-primary" style="font-size: 24px;"></i>
                                                    </div>
                                                    <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                        <div class="me-2">
                                                            <h6 class="mb-0 guideline-text">${guideline.details}</h6>
                                                            <input type="text" class="form-control form-control-sm guideline-edit" 
                                                                style="display: none;" value="${guideline.details}">
                                                        </div>
                                                        <div class="dropdown" style="position: static;">
                                                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                <i class="mdi mdi-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end" style="position: fixed;">
                                                                 <a class="dropdown-item" href="javascript:void(0);" 
                                                                    onclick="window.GuidelinesList.showEditModal(${deliverableId}, ${guideline.id})">
                                                                    Edit
                                                                </a>
                                                                <a class="dropdown-item" href="javascript:void(0);" 
                                                                    onclick="openGuidelinesModelConfirmation(${deliverableId}, ${guideline.id})">Delete</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            `).join('') : `
                                                <p class="text-center">No guidelines Added yet</p>
                                            `}
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 ps-0 ps-md-3 mt-3 mt-md-2" style="max-height: 300px; min-height: 200px; overflow-y: auto; position: relative; scrollbar-width: thin;">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 position-sticky" style="top: 0; background: white; z-index: 1; padding: 10px 0;">
                                        <h5 class="m-0 me-2">Requirements</h5>
                                    </div>
                                    <div class="pt-2">
                                        <ul class="p-0 m-0">
                                            ${requirements.length ? requirements.map(requirement => `
                                                <li class="d-flex mb-4 align-items-center pb-2" data-guideline-id="${requirement.id}">
                                                    <div class="flex-shrink-0 me-3">
                                                        <i class="mdi mdi-checkbox-marked-circle-outline text-warning" style="font-size: 24px;"></i>
                                                    </div>
                                                    <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                        <div class="me-2">
                                                            <h6 class="mb-0 guideline-text">${requirement.details}</h6>
                                                            <input type="text" class="form-control form-control-sm guideline-edit" 
                                                                style="display: none;" value="${requirement.details}">
                                                        </div>
                                                        <div class="dropdown" style="position: static;">
                                                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                                <i class="mdi mdi-dots-vertical"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end" style="position: fixed;">
                                                                <a class="dropdown-item" href="javascript:void(0);" 
                                                                    onclick="window.GuidelinesList.showEditModal(${deliverableId}, ${requirement.id})">Edit</a>
                                                                <a class="dropdown-item" href="javascript:void(0);" 
                                                                    onclick="openGuidelinesModelConfirmation(${deliverableId}, ${requirement.id})">Delete</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            `).join('') : `
                                                <p class="text-center">No requirements Added yet</p>
                                            `}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="text-center text-danger">
                            Error loading guidelines
                        </td>
                    </tr>
                `;
            });
    },

    openModal(deliverableId, deliverableName, campaignId) {
        const currentSlider = document.getElementById(`guidelinesModal-${deliverableId}`);
        if (!currentSlider) return;

        document.querySelectorAll('[id^="guidelinesModal-"]').forEach(slider => {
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
        if (window.ContentApprovals) {
            window.ContentApprovals.closeAllSliders();
        }

        // Now set active state for current icon
        this.setActiveState(deliverableId);

        // Show current slider
        const statsElement = document.querySelector(`div[data-deliverable-id1="${deliverableId}"]`);
        if (statsElement) {
            statsElement.after(currentSlider);
            currentSlider.className = 'col-lg-9 campaign-creator-style';
            $(currentSlider).slideDown(300, () => {
                this.loadGuidelines(deliverableId);
            });
        }
    },

    setActiveState(deliverableId) {
        // First remove all active states
        document.querySelectorAll('.active-section, .active-icon').forEach(el => {
            el.classList.remove('active-section', 'active-icon');
        });

        // Then set active state for current icon
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="guidelines"]`);
        if (iconContainer) {
            iconContainer.classList.add('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.add('active-icon');
            }
        }
    },

    closeAllSliders() {
        document.querySelectorAll('[id^="guidelinesModal-"]').forEach(slider => {
            const deliverableId = slider.id.split('-')[1];
            this.closeSlider(deliverableId);
        });
    },

    closeSlider(deliverableId) {
        const slider = document.getElementById(`guidelinesModal-${deliverableId}`);
        if (!slider) return;

        // Remove active states
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="guidelines"]`);
        if (iconContainer) {
            iconContainer.classList.remove('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.remove('active-icon');
            }
        }

        $(slider).slideUp(300);
    }
};

function openGuidelinesModelConfirmation(deliverableId, guidelineId) {
    console.log("in open deliverable model");
    const modalElement = document.getElementById("deleteGuidelineModal");
    if (!modalElement) {
        console.error("Modal element not found!");
        return;
    }

    const modalInstance = new bootstrap.Modal(modalElement);
    const confirmBtn = modalElement.querySelector("#confirmDeleteGuidelineButton");
    
    if (confirmBtn) {
        // Remove any existing click handlers
        confirmBtn.replaceWith(confirmBtn.cloneNode(true));
        const newConfirmBtn = modalElement.querySelector("#confirmDeleteGuidelineButton");
        
        // Add new click handler
        newConfirmBtn.addEventListener('click', () => {
            window.GuidelinesList.deleteGuideline(guidelineId, deliverableId);
        });
    }

    console.log("in open deliverable model 1", modalInstance);
    modalInstance.show();
}

function enableGuidelineEdit(deliverableId, guidelineId) {
    const row = document.querySelector(`tr[data-guideline-id="${guidelineId}"]`);
    if (!row) return;

    const textElement = row.querySelector('.guideline-text');
    const inputField = row.querySelector('.guideline-edit');
    const typeTextElement = row.querySelector('.guideline-type-text');
    const typeEditElement = row.querySelector('.guideline-type-edit');
    const editActions = row.querySelector('.edit-actions');
    const saveActions = row.querySelector('.save-actions');

    // Store original values
    inputField.dataset.original = textElement.textContent.trim();
    typeEditElement.dataset.original = typeTextElement.textContent.trim();

    // Show edit fields, hide text
    textElement.style.display = 'none';
    inputField.style.display = 'block';
    typeTextElement.style.display = 'none';
    typeEditElement.style.display = 'block';

    // Show save/cancel buttons, hide edit dropdown
    editActions.style.display = 'none';
    saveActions.style.display = 'flex';

    // Focus on input
    inputField.focus();
}

function saveGuidelineEdit(deliverableId, guidelineId) {
    const row = document.querySelector(`tr[data-guideline-id="${guidelineId}"]`);
    if (!row) return;

    const inputField = row.querySelector('.guideline-edit');
    const typeSelect = row.querySelector('.guideline-type-edit');
    const newDetails = inputField.value.trim();
    const newType = typeSelect.value;

    if (!newDetails) {
        toastr.error('Guideline details cannot be empty');
        return;
    }

    fetch(`/deliverables-guidelines/update/${guidelineId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            details: newDetails,
            type: newType
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.GuidelinesList.loadGuidelines(deliverableId);
            toastr.success('Guideline updated successfully');
        } else {
            toastr.error(data.message || 'Error updating guideline');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('Error updating guideline');
    });
}

function cancelGuidelineEdit(deliverableId, guidelineId) {
    const row = document.querySelector(`tr[data-guideline-id="${guidelineId}"]`);
    if (!row) return;

    const textElement = row.querySelector('.guideline-text');
    const inputField = row.querySelector('.guideline-edit');
    const typeTextElement = row.querySelector('.guideline-type-text');
    const typeEditElement = row.querySelector('.guideline-type-edit');
    const editActions = row.querySelector('.edit-actions');
    const saveActions = row.querySelector('.save-actions');

    // Restore original values
    textElement.textContent = inputField.dataset.original;
    typeEditElement.value = typeTextElement.dataset.original;

    // Show text, hide edit fields
    textElement.style.display = 'block';
    inputField.style.display = 'none';
    typeTextElement.style.display = 'block';
    typeEditElement.style.display = 'none';

    // Show edit dropdown, hide save/cancel buttons
    editActions.style.display = 'block';
    saveActions.style.display = 'none';

    window.GuidelinesList.loadGuidelines(deliverableId);
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.GuidelinesList.init();
});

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
                const isPdf = file.type === 'application/pdf';

                if (fileType !== 'image' && fileType !== 'video' && !isPdf) {
                    toastr.error('Please upload an image, video or PDF file');
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    toastr.error('File size exceeds 5MB limit');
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
                        removeBtn.addEventListener('click', function() {
                            removePreviewFile();
                            console.log('removeBtn');
                        });
                        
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
                    else if (isPdf) {
                        const pdf = document.createElement('embed');
                        pdf.src = event.target.result;
                        pdf.type = 'application/pdf';
                        pdf.style.width = '100%';
                        pdf.style.height = '500px';
                        pdf.style.border = 'none';

                        const previewWrapper = document.createElement('div');
                        previewWrapper.className = 'position-relative';
                        previewWrapper.appendChild(pdf);

                        previewContainer.appendChild(previewWrapper);
                    }
                    
                    previewContainer.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });
        }
        
        function removePreviewFile() {
            console.log('removePreviewFile');
            previewContainer.classList.add('d-none');
            previewContainer.innerHTML = '';
            contentFile.value = '';

            const removeExistingFile = document.getElementById('removeExistingFile');
            console.log('removeExistingFile 1', removeExistingFile);
            if (removeExistingFile) {
                removeExistingFile.value = '1';
            }
            console.log('removeExistingFile 2', removeExistingFile);
        }


        if (removePreview) {
            removePreview.addEventListener('click', removePreviewFile);
        }

    });
</script>