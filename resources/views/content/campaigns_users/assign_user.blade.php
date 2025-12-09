
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<div class="table-section-divider" id="divider-{{ $deliverable->id }}"></div>

<div class="card deliverable-card completed-deliverable"
id="creatorsModal-{{ $deliverable->id ?? '' }}"
     data-deliverable-id="{{ $deliverable->id }}"
     data-launch-date="{{ \Carbon\Carbon::parse($deliverable->launch_date)->format('Y-m-d') }}"
     data-creator-ids="{{ $deliverable->creators->pluck('id')->implode(',') }}" style="display: none;">

        <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Creators</h5>
                <!-- <button class="btn btn-warning btn-sm rounded-circle" onclick="window.CreatorsList.openMultipleCreatorsModal({{ $deliverable->id ?? '' }}, '{{ $deliverable->name ?? '' }}', {{ $campaign->id ?? '' }})" style="width: 32px; height: 32px; padding: 0;">
                <i class="mdi mdi-plus" style="font-size: 18px;"></i>
                </button> -->

                <button type="button" 
                        class="btn btn-warning btn-sm rounded-circle waves-effect waves-light" 
                        style="width: 40px; height: 40px; padding: 0;"
                        onclick="window.CreatorsList.openAddCreatorsModal({{ $deliverable->id ?? '' }}, '{{ $deliverable->name ?? '' }}', {{ $campaign->id ?? '' }})">
                    <i class="tf-icons mdi mdi-account-plus"></i>
                </button>

    
            </div>
            <table class="table creators-table">
                <thead class="table-light">
                    <tr>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="creatorsTableBody-{{ $deliverable->id }}">
                    <tr>
                        <td colspan="4" class="text-center">
                            <div class="loading-spinner"></div> Loading creators...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Creators Modal -->

    <div class="modal" id="simpleCreatorModal" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Campaign User</h5>
                <button type="button" class="btn-close" onclick="closeCreatorModal()"></button>
            </div>
            <div class="modal-body">
                @if (isset($updatecampaign) && $updatecampaign->id)
                    <form id="campaignUserForm" onsubmit="handleFormSubmit(event)">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <input type="hidden" name="campaign_id" value="{{ $updatecampaign->id }}">
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeCreatorModal()">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning">
                        No campaign selected. Please select a valid campaign to add users.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


    <style>
    .creators-slider {
        background: #fff;
        border-top: 1px solid #eee;
    }

    #creatorsModal-{{ $deliverable->id }} {
        /* margin: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        display: none;  */

        display: none;
        /* border-top: 2px solid #8f8f8f; */
        margin-left: 12px;
        padding-left: 0px;
    }

    .creators-table {
        margin-bottom: 0;
    }

    .close-slider {
        cursor: pointer;
        padding: 5px;
        border-radius: 50%;
    }

    .close-slider:hover {
        background-color: #f0f0f0;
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

    </style>

<style>
.table-section-divider {
    position: relative;
    height: 3px;
    background: linear-gradient(90deg, transparent, #696cff, transparent);
    margin: 15px 0;
    opacity: 0;
    transition: all 0.3s ease;
    width: 100%;
}

.table-section-divider::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    border-top: 10px solid #696cff;
    opacity: 0;
    transition: all 0.3s ease;
}

.table-section-divider.active {
    opacity: 1;
}

.table-section-divider.active::before {
    opacity: 1;
}

/* Table container styles */
.table-responsive {
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(105, 108, 255, 0.1);
    margin-top: 15px;
    background: white;
}

/* Animation for table appearance */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table-responsive.show {
    animation: slideDown 0.3s ease forwards;
}
</style>


<!-- Add these styles -->
<style>
#noResultsMessage {
    padding: 20px;
    color: #6c757d;
    background-color: #f8f9fa;
    border-radius: 4px;
    margin: 10px 0;
    width: 100%;
    text-align: center;
    position: relative;
    z-index: 1;
}

.creator-item[style*="display: none"] {
    display: none !important;
}

.creators-list {
    position: relative;
}
</style>



    <script>
    window.CreatorsList = {
        init() {
            this.setupEventListeners();
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
        },

        setupEventListeners() {
            document.addEventListener('DOMContentLoaded', () => {
                this.initializeSliders();
            });
        },

        initializeSliders() {
            document.querySelectorAll('[id^="creatorsModal-"]').forEach(slider => {
                slider.classList.add('creators-slider');
            });
        },

        // openModal(deliverableId, deliverableName, campaignId) {
        //     // Close any open sliders first
        //     this.closeAllSliders(deliverableId);

        //     const slider = document.getElementById(`creatorsModal-${deliverableId}`);
        //     if (!slider) return;

        //     if ($(slider).is(':hidden')) {
        //         $(slider).stop(true, true).slideDown(0, () => {
        //             this.loadCreators(deliverableId, deliverableName, campaignId);
        //         });
        //     } else {
        //         this.closeSlider(deliverableId);
        //     }

        // },


        openModal(deliverableId, deliverableName, campaignId) {
            const currentSlider = document.getElementById(`creatorsModal-${deliverableId}`);
            if (!currentSlider) return;

            document.querySelectorAll('[id^="creatorsModal-"]').forEach(slider => {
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
            if (window.GuidelinesList) {
                window.GuidelinesList.closeAllSliders();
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
                    this.loadCreators(deliverableId, deliverableName, campaignId);
                });
            }
        },
        openModal1(deliverableId, deliverableName, campaignId) {
            const currentSlider = document.getElementById(`creatorsModal-${deliverableId}`);
            const divider = document.getElementById(`divider-${deliverableId}`);
            const deliverableSection = document.querySelector(`[data-deliverable-id="${deliverableId}"]`);
            
            if (!currentSlider) return;

            // Toggle active states
            this.toggleActiveIcon(deliverableId, 'creators');

            // If current slider is already visible, close it
            if ($(currentSlider).is(':visible')) {
                this.closeSlider(deliverableId);
                return;
            }

            // Close all other sliders first
            this.closeAllSliders(deliverableId);

            // Show divider and add active class to section
            if (divider) {
                divider.classList.add('active');
            }
            if (deliverableSection) {
                deliverableSection.classList.add('active');
            }

            // Position and show the slider
            const statsElement = document.querySelector(`div[data-deliverable-id1="${deliverableId}"]`);
            if (statsElement) {
                statsElement.after(currentSlider);
                currentSlider.classList.add('deliverable-section');
                $(currentSlider).slideDown(300, () => {
                    this.loadCreators(deliverableId, deliverableName, campaignId);
                });
            }
        },

        closeSlider(deliverableId) {
            const slider = document.getElementById(`creatorsModal-${deliverableId}`);
            if (!slider) return;

            // Remove active states
            const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="creators"]`);
            if (iconContainer) {
                iconContainer.classList.remove('active-section');
                const icon = iconContainer.querySelector('.deliverable-icon');
                if (icon) {
                    icon.classList.remove('active-icon');
                }
            }

            $(slider).slideUp(300);
        },

        removeAllActiveStates() {
            document.querySelectorAll('.active-section').forEach(el => el.classList.remove('active-section'));
            document.querySelectorAll('.active-icon').forEach(el => el.classList.remove('active-icon'));
        },

        toggleActiveIcon(deliverableId, type, forceState = null) {
            
            // Remove active state from all icons
            // document.querySelectorAll('.deliverable-icon').forEach(icon => {
            //     icon.classList.remove('active-icon');
            // });
            document.querySelectorAll('.active-section').forEach(section => {
                section.classList.remove('active-section');
            });

            // Add active state to current icon if opening
            if (forceState !== false) {
                const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] .d-flex[data-icon-type="${type}"]`);
                console.log('Found icon container:', iconContainer);
                
                if (iconContainer) {
                    iconContainer.classList.add('active-section');
                    const icon = iconContainer.querySelector('.deliverable-icon');
                    if (icon) {
                        icon.classList.add('active-icon');
                    }
                }
            }
        },

        loadCreators1(deliverableId, deliverableName, campaignId) {
            // First fetch assigned creators for this deliverable
            fetch(`/deliverables/${deliverableId}/assigned-creators`)
                .then(response => response.json())
                .then(assignedCreators => {
                    // Then fetch all creators with campaign ID as query parameter
                    return fetch(`/campaigns-users/creators?campaign_id=${campaignId}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        },
                        method: 'GET'  // GET requests don't have a body
                    })
                    .then(response => response.json())
                    .then(creators => {
                        const tbody = document.getElementById(`creatorsTableBody-${deliverableId}`);
                        if (!tbody) return;

                        // Add loading state
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center"><div class="loading-spinner"></div> Loading creators...</td></tr>';

                        // Check if creators array is empty
                        if (creators.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="4" class="text-center">
                                        <div class="alert alert-warning mb-0">
                                            No creators found
                                        </div>
                                    </td>
                                </tr>`;
                            return;
                        }

                        // Update table with creators data
                        tbody.innerHTML = creators.map(user => {
                            const isAssigned = assignedCreators.some(ac => ac.user_id === user.id);
                            return `
                                <tr>
                                    <td>
                                        <img src="${user.profile_image 
                                            ? '/storage/' + user.profile_image 
                                            : '/assets/img/avatars/1.png'}"
                                            alt="Avatar" class="rounded-circle" width="32">
                                    </td>
                                    <td>${user.name}</td>
                                    <td>${user.email}</td>
                                    <td style="text-align: center;">
                                        ${isAssigned ? 
                                            `<button class="btn btn-danger" 
                                                id="btn-${deliverableId}-${user.id}" 
                                                onclick="window.CreatorsList.unassignUser(${user.id}, ${deliverableId}, '${deliverableName}', ${campaignId})">
                                                Unassign
                                            </button>` :
                                            `<button class="btn btn-warning" 
                                                id="btn-${deliverableId}-${user.id}" 
                                                onclick="window.CreatorsList.assignUser(${user.id}, ${deliverableId}, '${deliverableName}', ${campaignId})">
                                                Assign
                                            </button>`
                                        }
                                    </td>
                                </tr>
                            `;
                        }).join('');
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    const tbody = document.getElementById(`creatorsTableBody-${deliverableId}`);
                    if (tbody) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="4" class="text-center text-danger">
                                    <i class="mdi mdi-alert-circle"></i> Error loading creators list. Please try again.
                                </td>
                            </tr>
                        `;
                    }
                    this.showError('Error loading creators list');
                });
        },


        loadCreators(deliverableId, deliverableName, campaignId) {
            // Only fetch assigned creators for this deliverable
            fetch(`/deliverables/${deliverableId}/assigned-creators`)
                .then(response => response.json())
                .then(assignedCreators => {

                    const tbody = document.getElementById(`creatorsTableBody-${deliverableId}`);
                    if (!tbody) return;

                    tbody.innerHTML = '<tr><td colspan="4" class="text-center"><div class="loading-spinner"></div> Loading creators...</td></tr>';

                    if (!assignedCreators || assignedCreators.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="4" class="text-center">
                                    <div class="alert alert-warning mb-0">
                                        No assigned creators found
                                    </div>
                                </td>
                            </tr>`;
                        return;
                    }

                    // Update table with only assigned creators data
                    tbody.innerHTML = assignedCreators.map(creator => {
                        // Safely access nested properties

                        const profileImage = creator?.profile_image || creator?.user?.profile_image;
                        const name = creator?.name || creator?.user?.name;
                        const email = creator?.email || creator?.user?.email;
                        const userId = creator?.id || creator?.user_id || creator?.user?.id;

                        return `
                            <tr>
                                <td>
                                    <img src="${profileImage 
                                        ? '/storage/' + profileImage 
                                        : '/assets/img/avatars/1.png'}"
                                        alt="Avatar" class="rounded-circle" width="32">
                                </td>
                                <td>${name || 'N/A'}</td>
                                <td>${email || 'N/A'}</td>
                                <td style="text-align: center;">
                                    <button class="btn btn-danger" 
                                        id="btn-${deliverableId}-${userId}" 
                                        onclick="window.CreatorsList.unassignUser(${userId}, ${deliverableId}, '${deliverableName}', ${campaignId})">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('');
                })
                .catch(error => {
                    console.error('Error:', error);
                    const tbody = document.getElementById(`creatorsTableBody-${deliverableId}`);
                    if (tbody) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="4" class="text-center text-danger">
                                    <i class="mdi mdi-alert-circle"></i> Error loading creators list. Please try again.
                                </td>
                            </tr>
                        `;
                    }
                    this.showError('Error loading creators list');
                });
        },

        assignUser(userId, deliverableId, deliverableName, campaignId) {
            console.log("in assing user");
            // const button = document.getElementById(`btn-${deliverableId}-${userId}`);
            // const originalContent = button.innerHTML;
            // button.innerHTML = '<div class="loading-spinner"></div>Assigning...';
            // button.disabled = true;

            fetch(`/deliverables/assign-creator`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    deliverable_id: deliverableId,
                    creator_id: userId,
                    campaign_id: campaignId,
                    deliverable_name: deliverableName
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update all instances of the creators count
                    const creatorElements = document.querySelectorAll(`[data-deliverable-id="${deliverableId}"] h5.mb-0`);
                    creatorElements.forEach(element => {
                        if (element.closest('.d-flex')?.querySelector('.small.mb-1')?.textContent.includes('Creators')) {
                            const currentCount = parseInt(element.textContent) || 0;
                            element.textContent = currentCount + 1;
                        }
                    });

                    // Refresh only the creators list
                    this.loadCreators(deliverableId, deliverableName, campaignId);

                    // Update the parent window's data without refreshing the entire list
                    if (window.parent && typeof window.parent.updateDeliverableStats === 'function') {
                        const newCount = parseInt(creatorElements[0]?.textContent) || 0;
                        window.parent.updateDeliverableStats(deliverableId, {
                            creatorsCount: newCount
                        });
                    }

                    toastr.success('Creator assigned successfully');
                } else {
                    throw new Error(data.message || 'Failed to assign creator');
                }
            })
            .catch(error => {
                toastr.error('Error assigning creator');
                button.innerHTML = originalContent;
                button.disabled = false;
            });
        },

        unassignUser(userId, deliverableId, deliverableName, campaignId) {
            const button = document.getElementById(`btn-${deliverableId}-${userId}`);
            const originalContent = button.innerHTML;
            button.innerHTML = '<div class="loading-spinner"></div>Removing...';
            button.disabled = true;

            fetch(`/deliverables/unassign-creator`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    deliverable_id: deliverableId,
                    creator_id: userId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update all instances of the creators count
                    const creatorElements = document.querySelectorAll(`[data-deliverable-id="${deliverableId}"] h5.mb-0`);
                    creatorElements.forEach(element => {
                        if (element.closest('.d-flex')?.querySelector('.small.mb-1')?.textContent.includes('Creators')) {
                            const currentCount = parseInt(element.textContent) || 0;
                            element.textContent = Math.max(0, currentCount - 1);
                        }
                    });

                    // Refresh only the creators list
                    this.loadCreators(deliverableId, deliverableName, campaignId);

                    // Update the parent window's data without refreshing the entire list
                    if (window.parent && typeof window.parent.updateDeliverableStats === 'function') {
                        const newCount = parseInt(creatorElements[0]?.textContent) || 0;
                        window.parent.updateDeliverableStats(deliverableId, {
                            creatorsCount: newCount
                        });
                    }

                    toastr.success('Creator unassigned successfully');
                } else {
                    throw new Error(data.message || 'Failed to unassign creator');
                }
            })
            .catch(error => {
                toastr.error('Error unassigning creator');
                button.innerHTML = originalContent;
                button.disabled = false;
            });
        },

        showSuccess(message) {
            console.log('Success:', message);
        },

        showError(message) {
            console.error('Error:', message);
        },




        //add for creators

        openAddCreatorsModal1(deliverableId, deliverableName) {
            const modal = document.getElementById('addCreatorsModal');
            if (!modal) return;

            // Store the current deliverable info in the modal's data attributes
            modal.dataset.deliverableId = deliverableId;
            modal.dataset.deliverableName = deliverableName;
            modal.dataset.campaignId = document.querySelector('input[name="campaign_id"]')?.value;

            // Show the modal
            $('#addCreatorsModal').modal('show');
        },

        
        openAddCreatorsModal(deliverableId, deliverableName, campaignId) {
        // First fetch assigned creators
        fetch(`/deliverables/${deliverableId}/assigned-creators`)
            .then(response => response.json())
            .then(assignedCreators => {
                const modal = document.getElementById('addCreatorsModal');
                if (!modal) return;

                // Store the current deliverable info in the modal's data attributes
                modal.dataset.deliverableId = deliverableId;
                modal.dataset.deliverableName = deliverableName;
                modal.dataset.campaignId = campaignId;

                // Pre-check assigned creators
                const checkboxes = modal.querySelectorAll('.add-creator-checkbox');
                checkboxes.forEach(checkbox => {
                    const creatorId = parseInt(checkbox.dataset.creatorId);
                    // Check if this creator is in the assigned creators list
                    const isAssigned = assignedCreators.some(ac => 
                        ac.user_id === creatorId || ac.id === creatorId
                    );
                    checkbox.checked = isAssigned;
                    // Optionally disable the checkbox if already assigned
                    // checkbox.disabled = isAssigned;
                });

                // Show the modal
                $(modal).modal('show');
            })
            .catch(error => {
                console.error('Error fetching assigned creators:', error);
                toastr.error('Error loading assigned creators');
            });
    },

    async addSelectedCreators() {
        const modal = document.getElementById('addCreatorsModal');
        if (!modal) return;

        const addSelectedCreatorsBtn = document.getElementById('addSelectedCreatorsBtn');

        addSelectedCreatorsBtn.disabled = true;
        addSelectedCreatorsBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

        const deliverableId = modal.dataset.deliverableId;
        const deliverableName = modal.dataset.deliverableName;
        const campaignId = modal.dataset.campaignId;

        try {
            const response = await fetch(`/deliverables/${deliverableId}/assigned-creators`);
            const assignedCreators = await response.json();

            const selectedCheckboxes = document.querySelectorAll('.add-creator-checkbox:checked');
            const newAssignments = Array.from(selectedCheckboxes).filter(checkbox => {
                const creatorId = parseInt(checkbox.dataset.creatorId);
                return !assignedCreators.some(ac => ac.user_id === creatorId || ac.id === creatorId);
            });

            console.log('New assignments to process:', newAssignments.length);

            if (newAssignments.length === 0) {
                toastr.info('No new creators to assign');
                $(modal).modal('hide');
                return;
            }

            const assignmentPromises = newAssignments.map(checkbox => {
                const creatorId = checkbox.dataset.creatorId;
                return this.assignUser(creatorId, deliverableId, deliverableName, campaignId);
            });

            await Promise.all(assignmentPromises);

            this.loadCreators(deliverableId, deliverableName, campaignId);
            $(modal).modal('hide');

        } catch (error) {
            console.error('Error assigning creators:', error);
            toastr.error('Error assigning some creators');
        } finally {
            addSelectedCreatorsBtn.disabled = false;
            addSelectedCreatorsBtn.innerHTML = 'Add Selected';
        }
    },

    setActiveState(deliverableId) {
        // First remove all active states
        document.querySelectorAll('.active-section, .active-icon').forEach(el => {
            el.classList.remove('active-section', 'active-icon');
        });

        // Then set active state for current icon
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="creators"]`);
        if (iconContainer) {
            iconContainer.classList.add('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.add('active-icon');
            }
        }
    },

    closeAllSliders() {
        console.log('in creator');
        document.querySelectorAll('[id^="creatorsModal-"]').forEach(slider => {
            const deliverableId = slider.id.split('-')[1];
            this.closeSlider(deliverableId);
        });
    },

    closeCreatorsTable() {
        // Get the modal element
        const modal = document.getElementById('addCreatorsModal');
        if (!modal) return;

        // Clear the search input
        const searchInput = document.getElementById('creatorSearchInput');
        if (searchInput) {
            searchInput.value = '';
            // Trigger the search function to show all creators again
            // this.filterCreators('');
        }
        const clearSearchInputCreators = document.querySelector('.clear-search-input-creators');
        clearSearchInputCreators.style.display = 'none';

        // Hide the modal
        $(modal).modal('hide');

        // Reset any checked checkboxes
        const checkboxes = modal.querySelectorAll('.add-creator-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });

        // Show all creator items that might have been hidden by search
        const creatorItems = modal.querySelectorAll('.creator-item');
        creatorItems.forEach(item => {
            item.style.display = '';
        });

        const noResultsMessages = document.querySelectorAll('.no-results-message, #noResultsMessage, #noResultsMsg2');
        noResultsMessages.forEach(msg => {
            if (msg) {
                msg.remove();
            }
        });
    },
    
    };


    


    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        window.CreatorsList.init();
    });

    </script>



<!-- Update the filterCreators function in the script -->
<script>
function filterCreators(searchTerm) {
    console.log('Filtering with term:', searchTerm);
    searchTerm = searchTerm.toLowerCase().trim();
    
    const listGroup = document.getElementById('creatorsListGroup');
    const creatorItems = document.querySelectorAll('.creator-item');
    let hasResults = false;

    // First remove existing no results message if it exists
    const existingMessage = document.getElementById('noResultsMessage');
    if (existingMessage) {
        existingMessage.remove();
    }

    creatorItems.forEach(item => {
        const name = item.querySelector('h6').textContent.toLowerCase();
        const email = item.querySelector('small').textContent.toLowerCase();
        
        if (name.includes(searchTerm) || email.includes(searchTerm)) {
            item.style.display = '';
            hasResults = true;
        } else {
            item.style.display = 'none';
        }
    });

    // If no results found, add the message at the top of the list
    if (!hasResults) {
        const noResultsMsg = document.createElement('div');
        noResultsMsg.id = 'noResultsMessage';
        noResultsMsg.className = 'text-center text-muted py-3';
        noResultsMsg.textContent = 'No creators found';
        
        // Insert at the beginning of the list group
        if (listGroup.firstChild) {
            listGroup.insertBefore(noResultsMsg, listGroup.firstChild);
        } else {
            listGroup.appendChild(noResultsMsg);
        }

        // Hide all creator items when no results
        creatorItems.forEach(item => {
            item.style.display = 'none';
        });
    }
}

// Add these helper functions
function updateNoResultsMessage(hasResults) {
    const listGroup = document.getElementById('creatorsListGroup');
    let noResultsMsg = document.getElementById('noResultsMessage');

    if (!hasResults) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMessage';
            noResultsMsg.className = 'text-center text-muted py-3';
            noResultsMsg.textContent = 'No creators found';
            
            // Insert at the beginning of the list
            if (listGroup.firstChild) {
                listGroup.insertBefore(noResultsMsg, listGroup.firstChild);
            } else {
                listGroup.appendChild(noResultsMsg);
            }
        }
        noResultsMsg.style.display = '';
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}
</script>


<!-- 
<script>
window.showCreatorModal1 = function() {
    const modal = document.getElementById('campaignUserModal');
    console.log('modal', modal);  // Debug log
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
};

window.closeCreatorModal = function() {
    const modal = document.getElementById('simpleCreatorModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
};

window.handleFormSubmit = function(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    fetch('{{ route('campaigns_users.store') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success('User added successfully');
            window.closeCreatorModal();
            // Optionally refresh the page or update the UI
            location.reload();
        } else {
            toastr.error(data.message || 'Error adding user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('Error adding user');
    });
};

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('simpleCreatorModal');
    if (event.target === modal) {
        closeCreatorModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCreatorModal();
    }
});

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded');
    const modal = document.getElementById('simpleCreatorModal');
    console.log('Modal element:', modal); 
});




</script> -->


<!-- 
<script>
    function openAddCreatorsModal() {
        console.log("test")
        const modalTitle = document.getElementById('modalTitle');
        const form = document.getElementById('campaignUserForm');
        const formMethod = document.getElementById('formMethod');
        const nameInput = document.getElementById('nameBasic');
        const emailInput = document.getElementById('emailBasic');
        const statusInput = document.getElementById('status');
        const profileImageInput = document.getElementById('profile_image');

        if (!modalTitle || !form || !formMethod || !nameInput || !emailInput || !statusInput || !profileImageInput) {
            alert('Error: No campaign add. Please add a valid campaign..');
            return;
        }

            modalTitle.textContent = 'Add Campaign User';
            form.action = '{{ route('campaigns_users.store') }}';
            formMethod.value = 'POST';
            nameInput.value = '';
            emailInput.value = '';
            statusInput.value = '';
            profileImageInput.value = '';
        

        $('#addCreatorsModal').modal('show');
    }
</script> -->

        <!-- body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success('User added successfully');
            window.closeCreatorModal();
            // Optionally refresh the page or update the UI
            location.reload();
        } else {
            toastr.error(data.message || 'Error adding user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('Error adding user');
    });
};

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('simpleCreatorModal');
    if (event.target === modal) {
        closeCreatorModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCreatorModal();
    }
});

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded');
    const modal = document.getElementById('simpleCreatorModal');
    console.log('Modal element:', modal); 
}); -->






<!-- 
<script>
    function openAddCreatorsModal() {
        console.log("test")
        const modalTitle = document.getElementById('modalTitle');
        const form = document.getElementById('campaignUserForm');
        const formMethod = document.getElementById('formMethod');
        const nameInput = document.getElementById('nameBasic');
        const emailInput = document.getElementById('emailBasic');
        const statusInput = document.getElementById('status');
        const profileImageInput = document.getElementById('profile_image');

        if (!modalTitle || !form || !formMethod || !nameInput || !emailInput || !statusInput || !profileImageInput) {
            alert('Error: No campaign add. Please add a valid campaign..');
            return;
        }

            modalTitle.textContent = 'Add Campaign User';
            form.action = '{{ route('campaigns_users.store') }}';
            formMethod.value = 'POST';
            nameInput.value = '';
            emailInput.value = '';
            statusInput.value = '';
            profileImageInput.value = '';
        

        $('#addCreatorsModal').modal('show');
    }
</script> -->


