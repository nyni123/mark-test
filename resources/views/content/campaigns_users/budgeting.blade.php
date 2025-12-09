
<div class="table-responsive" id="budgetingModal-{{ $deliverable->id ?? '' }}" style="display: none;">
    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Budgeting</h5>
            <button class="btn btn-warning btn-sm rounded-circle" onclick="window.BudgetingList.showBudgetAddModal({{ $deliverable->id ?? '' }})" style="width: 32px; height: 32px; padding: 0;">
                <i class="mdi mdi-plus" style="font-size: 18px;"></i>
            </button>
        </div>
        <table class="table budgeting-table">
            <tbody id="budgetingTableBody-{{ $deliverable->id }}">
                <!-- Dynamic content will be loaded here -->
            </tbody>
        </table>
    </div>
</div>


<style>
.budgeting-slider {
    background: #fff;
    border-top: 1px solid #eee;
    width: 100%;
    padding: 0;
}

#budgetingModal-{{ $deliverable->id }} {
    display: none;
    margin-left: 12px;
    padding-left: 0px;
}

.budgeting-table {
    margin-bottom: 0;
    width: 100%;
}

.card {
    margin: 0;
    padding: 0;
    width: 100%;
}

.budgeting-table td, 
.budgeting-table th {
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

.form-control {
    padding: 0.375rem 0.75rem;
    font-size: 0.9375rem;
    font-weight: 400;
    line-height: 1.53;
    border: 1px solid #d9dee3;
    border-radius: 0.375rem;
}

.gap-2 {
    gap: 0.5rem!important;
}
</style>


<style>
.budgeting-slider {
    background: #fff;
    border-top: 1px solid #eee;
    width: 100%;
    padding: 0;
}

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
</style>

<script>
window.BudgetingList = {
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
        document.querySelectorAll('[id^="budgetingModal-"]').forEach(slider => {
            slider.classList.add('budgeting-slider');
        });
    },

    showBudgetModal(deliverableId, budgetId = null) {
        const modal = document.getElementById('addBudgetModal');
        if (!modal) {
            console.error('Modal not found');
            return;
        }
        console.log('in showBudgetModal');
        // Store IDs
        document.getElementById('currentDeliverableId').value = deliverableId;
        document.getElementById('currentBudgetDeliverableId').value = budgetId || '';

        const modalTitle = document.getElementById('budgetModalTitle');
        modalTitle.textContent = budgetId ? 'Edit Budget' : 'Add New Budget';

        if (budgetId) {
            console.log('budgetId showBudgetModal', budgetId);
            fetch(`/deliverable-budgets/${budgetId}/get-budget`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const name = document.getElementById('newBudgetName-{{ $deliverable->id }}');
                    const creator = document.getElementById('newBudgetCreator-{{ $deliverable->id }}');
                    const price = document.getElementById('newBudgetPrice-{{ $deliverable->id }}');
                    console.log('name', name);
                    console.log('creator', creator);
                    console.log('price', price);
                    name.value = data.budget.name || '';
                    creator.value = data.budget.creator_id || 'budget';
                    price.value = data.budget.price || '';
                } else {
                    toastr.error('Error loading budget data');
                    document.getElementById('newBudgetName-{{ $deliverable->id }}').value = '';
                    document.getElementById('newBudgetCreator-{{ $deliverable->id }}').value = '';
                    document.getElementById('newBudgetPrice-{{ $deliverable->id }}').value = '';

                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('Error loading budget data');
            });
        } else {
            document.getElementById('newBudgetName-{{ $deliverable->id }}').value = '';
            document.getElementById('newBudgetCreator-{{ $deliverable->id }}').value = '';
            document.getElementById('newBudgetPrice-{{ $deliverable->id }}').value = '';
        }

        const bootstrapModal = new bootstrap.Modal(modal);
        console.log('bootstrapModal', bootstrapModal);
        bootstrapModal.show();

        const saveBtn = document.getElementById('saveBudgetBtn');
        console.log('saveBtn', saveBtn);
        saveBtn.onclick = () => this.saveBudget();
    },

    showBudgetAddModal(deliverableId) {
        const modal = document.getElementById('addBudgetModal');
        if (!modal) {
            console.error('Modal not found');
            return;
        }

        document.getElementById('currentDeliverableId').value = deliverableId;
        document.getElementById('currentBudgetDeliverableId').value = '';
        
        document.getElementById('newBudgetName').value = '';
        document.getElementById('newBudgetCreator').value = '';
        document.getElementById('newBudgetPrice').value = '';

        document.getElementById('newBudgetNameError').classList.add('d-none');
        document.getElementById('newBudgetPriceError').classList.add('d-none');
        document.getElementById('budgetErrorAlert').classList.add('d-none');
        document.getElementById('budgetErrorAlert').textContent = '';
        document.getElementById('newBudgetName').style.borderColor = '';
        document.getElementById('newBudgetPrice').style.borderColor = '';

        const campaignId = document.querySelector('[name="campaign_id"]').value;

        fetch(`/campaigns-users/creators?campaign_id=${campaignId}`)
            .then(response => response.json())
            .then(creators => {
                const selectElement = document.getElementById('newBudgetCreator');
                // Clear existing options except the first one
                selectElement.innerHTML = '<option value="">Select Creator</option>';

                if (creators.length === 0) {
                    const option = document.createElement('option');
                    option.value = "";
                    option.textContent = "No Creators Added for this campaign";
                    selectElement.appendChild(option);
                    return;
                }

                // Add creators to select box
                creators.forEach(creator => {
                    const option = document.createElement('option');
                    option.value = creator.id;
                    option.textContent = creator.name;
                    selectElement.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading creators:', error);
                const selectElement = document.getElementById('newBudgetCreator');
                selectElement.innerHTML = '<option value="">Error loading creators</option>';
            });

        // Show modal
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();

        // Add click handler for save button
        const saveBtn = document.getElementById('saveBudgetBtn');
        console.log('saveBtn 1', saveBtn);
        saveBtn.onclick = () => this.saveBudget();
    },

    showBudgetEditModal(deliverableId, budgetId) {
        const modal = document.getElementById('addBudgetModal');
        if (!modal) {
            console.error('Modal not found');
            return;
        }

        // Update modal title
        document.getElementById('budgetModalTitle').textContent = 'Edit Budget';
        
        // Store IDs
        document.getElementById('currentDeliverableId').value = deliverableId;
        document.getElementById('currentBudgetDeliverableId').value = budgetId;

        document.getElementById('newBudgetNameError').classList.add('d-none');
        document.getElementById('newBudgetPriceError').classList.add('d-none');
        document.getElementById('budgetErrorAlert').classList.add('d-none');
        document.getElementById('newBudgetName').style.borderColor = '';
        document.getElementById('newBudgetPrice').style.borderColor = '';

        // Get campaign_id for loading creators
        const campaignId = document.querySelector('[name="campaign_id"]').value;

        // First load creators, then fetch budget details
        fetch(`/campaigns-users/creators?campaign_id=${campaignId}`)
            .then(response => response.json())
            .then(creators => {
                const selectElement = document.getElementById('newBudgetCreator');
                // Clear existing options
                selectElement.innerHTML = '<option value="">Select Creator</option>';

                // Check if creators array is empty
                if (creators.length === 0) {
                    const option = document.createElement('option');
                    option.value = "";
                    option.textContent = "No Creators Added for this campaign";
                    selectElement.appendChild(option);
                } else {
                    // Add creators to select box
                    creators.forEach(creator => {
                        const option = document.createElement('option');
                        option.value = creator.id;
                        option.textContent = creator.name;
                        selectElement.appendChild(option);
                    });
                }

                // Now fetch budget details
                return fetch(`/deliverable-budgets/${budgetId}/get-budget`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Set form values
                    document.getElementById('newBudgetName').value = data.budget.name || '';
                    document.getElementById('newBudgetPrice').value = data.budget.price || '';
                    
                    // Set creator if exists
                    const creatorSelect = document.getElementById('newBudgetCreator');
                    if (data.budget.creator_id) {
                        creatorSelect.value = data.budget.creator_id;
                    }

                    // Show modal
                    const bootstrapModal = new bootstrap.Modal(modal);
                    bootstrapModal.show();
                } else {
                    toastr.error('Error loading budget data');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('Error loading budget data');
            });

            const saveBtn = document.getElementById('saveBudgetBtn');
            saveBtn.onclick = () => this.saveBudget();
    },

    updateCampaignTotal() {
        const campaignTotalElement = document.querySelector('.campaign-total-budget');
        if (campaignTotalElement) {
            const campaignId = document.querySelector('[name="campaign_id"]').value;
            fetch(`/deliverable-budgets/campaigns/${campaignId}/all-deliverable-budgets`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const totalAmount = data.budgets.reduce((sum, budget) => {
                            return sum + parseFloat(budget.price);
                        }, 0);
                        campaignTotalElement.textContent = `$${totalAmount.toFixed(2)}`;
                    }
                })
                .catch(error => {
                    console.error('Error updating campaign total:', error);
                });
        }
    },

    saveBudget() {
        const modal = document.getElementById('addBudgetModal');
        const errorAlert = document.getElementById('budgetErrorAlert');
        const nameInput = document.getElementById('newBudgetName');
        const priceInput = document.getElementById('newBudgetPrice');

        const deliverableId = document.getElementById('currentDeliverableId').value;
        const budgetId = document.getElementById('currentBudgetDeliverableId').value;
        const name = document.getElementById('newBudgetName').value;
        const price = document.getElementById('newBudgetPrice').value;
        const creatorId = document.getElementById('newBudgetCreator').value;

        const nameError = document.getElementById('newBudgetNameError');
        const priceError = document.getElementById('newBudgetPriceError');

        nameError.classList.add('d-none');
        priceError.classList.add('d-none');
        errorAlert.classList.add('d-none');
        nameInput.style.borderColor = '';
        priceInput.style.borderColor = '';
        errorAlert.textContent = '';

        let hasError = false;

        if (!name) {
            nameError.classList.remove('d-none');
            nameInput.style.borderColor = 'red';
            hasError = true;
        }

        if (!price) {
            priceError.classList.remove('d-none');
            priceInput.style.borderColor = 'red';
            hasError = true;
        }

        if (hasError) return;

        const saveBtn = document.getElementById('saveBudgetBtn');
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Submitting...';

        const url = budgetId ? `/deliverable-budgets/${budgetId}/edit` : '/deliverable-budgets/store';
        const method = budgetId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                id: budgetId,
                deliverable_id: deliverableId,
                name: name,
                price: price,
                creator_id: creatorId || null
            })
        })
        .then(response => response.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save';

            if (data.success) {
                document.getElementById('newBudgetName').value = '';
                document.getElementById('newBudgetPrice').value = '';
                document.getElementById('newBudgetCreator').value = '';
                document.getElementById('currentDeliverableId').value = '';
                document.getElementById('currentBudgetDeliverableId').value = '';

                const bootstrapModal = bootstrap.Modal.getInstance(modal);
                bootstrapModal.hide();

                // Call the new function to update campaign total
                this.updateCampaignTotal();
                
                this.loadBudgets(deliverableId);
                toastr.success(budgetId ? 'Budget updated successfully' : 'Budget added successfully');
            } else {
                errorAlert.textContent = data.message || 'Error saving budget item';
                errorAlert.classList.remove('d-none');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save';
            errorAlert.textContent = 'Error saving budget item';
            errorAlert.classList.remove('d-none');
        });
    },

    loadBudgets(deliverableId) {
    const tbody = document.getElementById(`budgetingTableBody-${deliverableId}`);
    if (!tbody) return;

    // Show loading state
    tbody.innerHTML = `
        <tr>
            <td colspan="3" class="text-center">
                <div class="loading-spinner"></div> Loading budgets...
            </td>
        </tr>
    `;

    fetch(`/deliverable-budgets/${deliverableId}/get-budgets`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Separate creator expenses and other expenses
                const creatorExpenses = data.budgets.filter(b => b.creator_id !== null && b.creator_id !== '');
                const otherExpenses = data.budgets.filter(b => b.creator_id === null || b.creator_id === '');

                tbody.innerHTML = `
                    <div class="card h-100">
                        <div class="card-body row g-2">
                            <!-- Creators Expense Section -->
                            <div class="col-12 col-md-6 card-separator pe-0 pe-md-3" style="max-height: 300px; min-height: 200px; overflow-y: auto;">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 position-sticky" style="top: 0; background: white; z-index: 1; padding: 10px 0;">
                                    <h5 class="m-0 me-2">Creators Expense</h5>
                                </div>
                                <div class="pt-2">
                                    <ul class="p-0 m-0">
                                        ${creatorExpenses.length ? creatorExpenses.map(budget => `
                                            <li class="d-flex mb-4 align-items-center pb-2" data-budget-id="${budget.id}">
                                                <div class="flex-shrink-0 me-3">
                                                    <i class="mdi mdi-account-outline text-primary" style="font-size: 24px;"></i>
                                                </div>
                                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                    <div class="me-2">
                                                        <h6 class="mb-0">${budget.name}</h6>
                                                        <small class="text-muted">$${parseFloat(budget.price).toFixed(2)}</small>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                            <i class="mdi mdi-dots-vertical"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="javascript:void(0);" 
                                                                onclick="window.BudgetingList.showBudgetEditModal(${budget.deliverable_id}, ${budget.id})">Edit</a>
                                                            <a class="dropdown-item" href="javascript:void(0);" 
                                                                onclick="openBudgetingModelConfirmation(${budget.id}, ${budget.deliverable_id})">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        `).join('') : `
                                            <p class="text-center">No creator expenses added yet</p>
                                        `}
                                    </ul>
                                </div>
                            </div>

                            <!-- Other Expenses Section -->
                            <div class="col-12 col-md-6 ps-0 ps-md-3 mt-3 mt-md-2" style="max-height: 300px; min-height: 200px; overflow-y: auto;">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 position-sticky" style="top: 0; background: white; z-index: 1; padding: 10px 0;">
                                    <h5 class="m-0 me-2">Other Expenses</h5>
                                </div>
                                <div class="pt-2">
                                    <ul class="p-0 m-0">
                                        ${otherExpenses.length ? otherExpenses.map(budget => `
                                            <li class="d-flex mb-4 align-items-center pb-2" data-budget-id="${budget.id}">
                                                <div class="flex-shrink-0 me-3">
                                                    <i class="mdi mdi-currency-usd text-warning" style="font-size: 24px;"></i>
                                                </div>
                                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                    <div class="me-2">
                                                        <h6 class="mb-0">${budget.name}</h6>
                                                        <small class="text-muted">$${parseFloat(budget.price).toFixed(2)}</small>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                                            <i class="mdi mdi-dots-vertical"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="window.BudgetingList.showBudgetEditModal(${budget.deliverable_id}, ${budget.id})">Edit</a>
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="openBudgetingModelConfirmation(${budget.id}, ${budget.deliverable_id})">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        `).join('') : `
                                            <p class="text-center">No other expenses added yet</p>
                                        `}
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                `;

                // Update all total displays
                const totalAmount = data.budgets.reduce((sum, budget) => sum + parseFloat(budget.price), 0);
                const totalElements = document.querySelectorAll(`.budgeting-total[data-deliverable-id="${deliverableId}"]`);
                totalElements.forEach(element => {
                    element.textContent = `$${totalAmount.toFixed(2)}`;
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `
                <div class="card h-100">
                    <div class="card-body">
                        <p class="text-center text-danger">Error loading budget items</p>
                    </div>
                </div>
            `;
        });
},

    deleteBudget(budgetId, deliverableId) {
        fetch(`/deliverable-budgets/${budgetId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Call the new function to update campaign total
                this.updateCampaignTotal();
                
                this.loadBudgets(deliverableId);
                toastr.success('Budget item deleted successfully');
            } else {
                toastr.error(data.message || 'Error deleting budget item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('Error deleting budget item');
        });
    },

    openModal(deliverableId, deliverableName, campaignId) {
        const currentSlider = document.getElementById(`budgetingModal-${deliverableId}`);
        if (!currentSlider) return;

        document.querySelectorAll('[id^="budgetingModal-"]').forEach(slider => {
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
        if (window.GuidelinesList) {
            window.GuidelinesList.closeAllSliders();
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
                this.loadBudgets(deliverableId);
            });
        }
    },

    setActiveState(deliverableId) {
        // First remove all active states
        document.querySelectorAll('.active-section, .active-icon').forEach(el => {
            el.classList.remove('active-section', 'active-icon');
        });

        // Then set active state for current icon
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="budgeting"]`);
        if (iconContainer) {
            iconContainer.classList.add('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.add('active-icon');
            }
        }
    },

    closeAllSliders() {
        document.querySelectorAll('[id^="budgetingModal-"]').forEach(slider => {
            const deliverableId = slider.id.split('-')[1];
            this.closeSlider(deliverableId);
        });
    },

    closeSlider(deliverableId) {
        const slider = document.getElementById(`budgetingModal-${deliverableId}`);
        if (!slider) return;

        // Remove active states
        const iconContainer = document.querySelector(`[data-deliverable-id="${deliverableId}"] [data-icon-type="budgeting"]`);
        if (iconContainer) {
            iconContainer.classList.remove('active-section');
            const icon = iconContainer.querySelector('.deliverable-icon');
            if (icon) {
                icon.classList.remove('active-icon');
            }
        }

        $(slider).slideUp(300);
    },

};

    function openBudgetingModelConfirmation(budgetId, deliverableId) {
        const modalElement = document.getElementById("deleteBudgetModal");
        if (!modalElement) {
            console.error("Modal element not found!");
            return;
        }

        const modalInstance = new bootstrap.Modal(modalElement);
        const confirmBtn = modalElement.querySelector("#confirmDeleteBudgetButton");
        
        if (confirmBtn) {
            confirmBtn.replaceWith(confirmBtn.cloneNode(true));
            const newConfirmBtn = modalElement.querySelector("#confirmDeleteBudgetButton");
            
            newConfirmBtn.addEventListener('click', () => {
                window.BudgetingList.deleteBudget(budgetId, deliverableId);
                modalInstance.hide();
            });
        }

        modalInstance.show();
    }

document.addEventListener('DOMContentLoaded', () => {
    window.BudgetingList.init();
});
</script>