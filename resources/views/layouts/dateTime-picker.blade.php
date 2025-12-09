<style>
    .timepicker-modal {
        max-width: 325px;
        height: auto !important;
        border-radius: 8px;
        will-change: top, opacity;
        box-shadow: 0 24px 38px 3px rgba(0, 0, 0, 0.14), 0 9px 46px 8px rgba(0, 0, 0, 0.12), 0 11px 15px -7px rgba(0, 0, 0, 0.2);
        background-color: #fff;
        z-index: 9999 !important;
        position: fixed !important;
        transform: none !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        overflow: hidden !important;
    }
    
    .timepicker-modal:after {
        content: none !important;
    }
    
    .timepicker-container {
        display: flex;
        flex-direction: column;
        padding: 0;
    }
    
    .timepicker-digital-display {
        flex: 1;
        background-color: #b38bfe;
        padding: 10px;
        font-weight: 300;
        color: white;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }
    
    .timepicker-text-container {
        font-size: 3rem;
        font-weight: bold;
        text-align: center;
        color: white;
        font-weight: 400;
    }
    
    .timepicker-span-hours, .timepicker-span-minutes {
        cursor: pointer;
        color: white;
    }
    
    .timepicker-span-am-pm {
        display: flex;
        font-size: 1.3rem;
        color: white;
        opacity: 0.8;
        justify-content: center;
        gap: 2rem;
    }
    
    .timepicker-analog-display {
        flex: 2.5;
        padding: 20px;
        position: relative;
    }
    
    .timepicker-plate {
        background-color: #f5f5f5;
        border-radius: 50%;
        width: 270px;
        height: 270px;
        overflow: visible;
        position: relative;
        margin: 0 auto;
        margin-top: 10px;
        margin-bottom: 10px;
    }
    
    .timepicker-canvas,
    .timepicker-dial {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
    }
    
    .timepicker-minutes {
        visibility: hidden;
    }
    
    .timepicker-tick {
        border-radius: 50%;
        color: rgba(0, 0, 0, 0.87);
        line-height: 40px;
        text-align: center;
        width: 40px;
        height: 40px;
        position: absolute;
        cursor: pointer;
        font-size: 15px;
    }
    
    .timepicker-tick.active {
        background-color: #b38bfe;
        color: white;
    }
    
    .timepicker-footer {
        width: 280px;
        margin: 0 auto;
        padding-bottom: 5px;
        display: flex;
        justify-content: space-between;
    }
    
    .timepicker-clear {
        color: #F44336;
    }
    
    .timepicker-close, .timepicker-cancel {
        color: #b38bfe;
        text-transform: uppercase;
        font-weight: 500;
    }
    
    .timepicker-clear,
    .timepicker-close {
        padding: 0 20px;
    }
    
    /* Buttons */
    .btn-flat {
        border: none;
        border-radius: 4px;
        display: inline-block;
        height: 36px;
        line-height: 36px;
        padding: 0 16px;
        text-transform: uppercase;
        vertical-align: middle;
        -webkit-tap-highlight-color: transparent;
        background-color: transparent;
        color: #343434;
        cursor: pointer;
        transition: background-color .2s;
        font-weight: 500;
        font-size: 14px;
    }
    
    .btn-flat:hover {
        background-color: rgba(0,0,0,0.05);
    }
    
    /* Input field styling */
    .input-field {
        position: relative;
        margin-top: 1rem;
        margin-bottom: 1rem;
    }
    
    .input-field .timepicker, .input-field .datepicker {
        border: 1px solid #ddd;
        padding: 8px 12px;
        border-radius: 4px;
        width: 100%;
        font-size: 16px;
        cursor: pointer;
        background-color: white;
    }
    
    .input-field label {
        position: absolute;
        top: -20px;
        left: 0;
        font-size: 14px;
        color: #666;
    }
    
    /* Fix for hour and minute hands */
    .timepicker-canvas line {
        stroke: #b38bfe;
        stroke-width: 4;
        stroke-linecap: round;
    }
    
    .timepicker-canvas-out {
        opacity: 0.25;
    }
    
    .timepicker-canvas-bearing {
        stroke: none;
        fill: #b38bfe;
    }
    
    .timepicker-canvas-bg {
        stroke: none;
        fill: #b38bfe;
        fill-opacity: 0.25;
    }
    
    /* Active selected time */
    .timepicker-span-hours.text-primary,
    .timepicker-span-minutes.text-primary {
        color: white !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 600px) {
        .timepicker-modal, .datepicker-modal {
            max-width: 290px;
        }
        
        .timepicker-plate {
            width: 240px;
            height: 240px;
        }
        
        .timepicker-text-container {
            font-size: 3.5rem;
        }
    }
    
    /* Overlay background */
    .timepicker-modal-overlay, .datepicker-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9998;
    }
    
    /* Fix for extra space */
    .modal-overlay {
        display: none !important;
    }
    
    /* Improved Datepicker styles to match timepicker */
    .datepicker-modal {
        max-width: 325px;
        height: auto !important;
        border-radius: 8px;
        will-change: top, opacity;
        box-shadow: 0 24px 38px 3px rgba(0, 0, 0, 0.14), 0 9px 46px 8px rgba(0, 0, 0, 0.12), 0 11px 15px -7px rgba(0, 0, 0, 0.2);
        background-color: #fff;
        z-index: 9999 !important;
        position: fixed !important;
        transform: none !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        overflow: hidden !important;
    }
    
    .datepicker-date-display {
        background-color: #b38bfe;
        color: white;
        padding: 20px;
        font-weight: 300;
        text-align: center;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        display: flex;
        flex-direction: column !important;
    }
    
    .datepicker-date-display .year-text {
        font-size: 2rem;
        color: rgb(255 255 255);
        margin-bottom: 5px;
        font-weight: 700;
    }
    
    .datepicker-date-display .date-text {
        font-size: 1.8rem;
        font-weight: 400;
        color: white;
    }
    
    .datepicker-calendar-container {
        padding: 10px;
    }

     /* Improved month/year selector styling */
     .datepicker-controls {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-bottom: 10px;
        padding: 0 10px;
        background-color: #fff;
        border: none;
    }
    
    .datepicker-controls .select-wrapper {
        position: relative;
        margin: 0;
        flex: 1;
    }
    
    .datepicker-controls .select-wrapper input {
        border: none;
        text-align: center;
        margin: 0;
        color: #333;
        font-weight: 500;
        font-size: 1rem;
        cursor: pointer;
        background-color: transparent;
        border-bottom: none !important;
        box-shadow: none !important;
    }
    
    .datepicker-controls .select-wrapper .caret {
        fill: #b38bfe;
        right: 10px;
        top: 15px;
    }
    
    .month-prev, .month-next {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background-color: transparent;
        border-radius: 50%;
        transition: background-color 0.2s;
    }
    
    .month-prev:hover, .month-next:hover {
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .month-prev i, .month-next i {
        color: #b38bfe;
    }
    
    /* Dropdown styling */
    .dropdown-content {
        background-color: white;
        margin: 0;
        display: none;
        min-width: 100px;
        max-height: 650px;
        overflow-y: auto;
        opacity: 0;
        position: absolute;
        z-index: 9999;
        will-change: width, height;
        box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.16), 0 2px 10px 0 rgba(0, 0, 0, 0.12);
    }
    
    .dropdown-content li {
        clear: both;
        color: rgba(0, 0, 0, 0.87);
        cursor: pointer;
        min-height: 50px;
        line-height: 1.5rem;
        width: 100%;
        text-align: left;
    }
    
    .dropdown-content li:hover, .dropdown-content li.active {
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .dropdown-content li > span {
        font-size: 16px;
        color: #333;
        display: block;
        line-height: 22px;
        padding: 14px 16px;
    }
    
    .dropdown-content li > span:hover {
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .dropdown-content li.selected > span {
        color: #b38bfe;
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .datepicker-controls {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-bottom: 10px;
    }
    
    .datepicker-controls .select-wrapper input {
        border-bottom: none;
        text-align: center;
        margin: 0;
        color: #333;
    }
    
    .datepicker-controls .select-wrapper .caret {
        fill: #b38bfe;
    }
    
    .month-prev i, .month-next i {
        color: #b38bfe;
    }
    
    .datepicker-table {
        width: 100%;
        font-size: 1rem;
        margin-top: 10px;
        margin-bottom: 10px;
    }
    
    .datepicker-table th {
        padding: 10px 5px;
        text-align: center;
        font-weight: 400;
        color: #999;
    }
    
    .datepicker-table tr {
        border: none;
    }
    
    .datepicker-table td {
        padding: 0;
        text-align: center;
    }
    
    .datepicker-day-button {
        background-color: transparent;
        border: none;
        line-height: 38px;
        display: block;
        width: 38px;
        height: 38px;
        margin: 0 auto;
        padding: 0;
        border-radius: 50%;
        cursor: pointer;
        color: #333;
    }
    
    .datepicker-day-button:hover {
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .datepicker-table td.is-selected .datepicker-day-button {
        background-color: #b38bfe;
        color: #fff !important;
    }
    
    .datepicker-table td.is-today .datepicker-day-button {
        color: #b38bfe;
        border: 1px solid #b38bfe;
    }
    
    .datepicker-footer {
        width: 280px;
        margin: 0 auto;
        padding-bottom: 5px;
        display: flex;
        justify-content: space-between;
    }
    
    .datepicker-done, .datepicker-cancel, .datepicker-clear {
        color: #b38bfe;
        padding: 0 16px;
    }
    
    .datepicker-controls .select-wrapper {
        max-width: 125px;
        margin: 0 5px;
    }
    
    .datepicker-controls .select-wrapper input {
        font-weight: 500;
        padding-right: 25px;
    }
    
    .datepicker-controls .select-wrapper .dropdown-content {
        max-height: 200px;
    }
    
    .datepicker-controls .select-wrapper .dropdown-content li>span {
        padding: 10px 16px;
        color: #333;
    }
    
    .datepicker-controls .select-wrapper .dropdown-content li.selected>span {
        background-color: rgba(179, 139, 254, 0.25);
        color: #b38bfe;
    }

    .datepicker-controls {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-bottom: 10px;
        padding: 0 10px;
        background-color: #fff;
        border: none;
    }
    
    .datepicker-controls > div:first-child {
        display: none !important;
    }
    
    .select-month > span, .select-year > span {
        display: none !important;
    }
    
    /* Make sure only the dropdown is visible */
    .datepicker-controls .select-wrapper {
        position: relative;
        margin: 0;
        flex: 1;
    }
    
    .datepicker-controls .select-wrapper input {
        border: none !important;
        text-align: center;
        margin: 0;
        color: #333;
        font-weight: 500;
        font-size: 1rem;
        cursor: pointer;
        background-color: transparent;
        border-bottom: none !important;
        box-shadow: none !important;
    }
    
    /* Improve the prev/next month buttons */
    .month-prev, .month-next {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background-color: transparent;
        border-radius: 50%;
        transition: background-color 0.2s;
        border: 1px solid #eee;
    }
    
    .month-prev:hover, .month-next:hover {
        background-color: rgba(179, 139, 254, 0.1);
    }
    
    .month-prev i, .month-next i {
        color: #b38bfe;
    }
    
    .datepicker-controls:after {
        content: "";
        display: table;
        clear: both;
    }

    .datepicker-controls .selects-container {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
    }

    .datepicker-modal input:not([type]), .datepicker-modal input[type=text]:not(.browser-default), .datepicker-modal input[type=password]:not(.browser-default), .datepicker-modal input[type=email]:not(.browser-default), .datepicker-modal input[type=url]:not(.browser-default), .datepicker-modal input[type=time]:not(.browser-default), .datepicker-modal input[type=date]:not(.browser-default), .datepicker-modal input[type=datetime]:not(.browser-default), .datepicker-modal input[type=datetime-local]:not(.browser-default), .datepicker-modal input[type=tel]:not(.browser-default), .datepicker-modal input[type=number]:not(.browser-default), .datepicker-modal input[type=search]:not(.browser-default), .datepicker-modal textarea.materialize-textarea {
        background-color: transparent;
        border: none;
        border-bottom: 1px solid #9e9e9e;
        border-radius: 0;
        outline: none;
        height: 3rem;
        width: 100%;
        font-size: 16px;
        margin: 0 0 8px 0;
        padding: 0;
        -webkit-box-shadow: none;
        box-shadow: none;
        -webkit-box-sizing: content-box;
        box-sizing: content-box;
        -webkit-transition: border .3s, -webkit-box-shadow .3s;
        transition: border .3s, -webkit-box-shadow .3s;
        transition: box-shadow .3s, border .3s;
        transition: box-shadow .3s, border .3s, -webkit-box-shadow .3s
    }

    select {
        display: none
    }

    .datepicker-table abbr {
        text-decoration: none;
        color: #999;
    }

    .dropdown-content {
        background-color: #fff;
        margin: 0;
        display: none;
        min-width: 100px;
        overflow-y: auto;
        opacity: 0;
        position: absolute;
        left: 0;
        top: 0;
        z-index: 9999;
        -webkit-transform-origin: 0 0;
        transform-origin: 0 0
    }

    .dropdown-content:focus {
        outline: 0
    }

    .dropdown-content li {
        clear: both;
        color: rgba(0,0,0,0.87);
        cursor: pointer;
        min-height: 50px;
        line-height: 1.5rem;
        width: 100%;
        text-align: left
    }

    .dropdown-content li:hover,.dropdown-content li.active {
        background-color: #eee
    }

    .dropdown-content li:focus {
        outline: none
    }

    .dropdown-content li.divider {
        min-height: 0;
        height: 1px
    }

    .dropdown-content li>a,.dropdown-content li>span {
        font-size: 16px;
        color: #b38bfe;
        display: block;
        line-height: 22px;
        padding: 14px 16px
    }

    .dropdown-content li>span>label {
        top: 1px;
        left: 0;
        height: 18px
    }

    .dropdown-content li>a>i {
        height: inherit;
        line-height: inherit;
        float: left;
        margin: 0 24px 0 0;
        width: 24px
    }

    .datepicker-controls .select-wrapper .caret {
        display: none
    }

    ul:not(.browser-default) {
        padding-left: 0;
        list-style-type: none;
    }

    .is-disabled {
        background: transparent;
        border-color: transparent;
        cursor: not-allowed;
        color: rgba(57, 57, 57, 0.1);
    }
    .is-disabled button {
        background: transparent !important;
        border: none !important;
        color: rgba(57, 57, 57, 0.1) !important;
        cursor: not-allowed !important; 
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof M === 'undefined') {
            var script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js';
            script.onload = initializePickers;
            document.head.appendChild(script);
        } else {
            initializePickers();
        }
        
        function initializePickers() {
            var originalAddEventListener = EventTarget.prototype.addEventListener;
            var focusTrapListeners = [];
            
            EventTarget.prototype.addEventListener = function(type, listener, options) {
                if (type === 'focusin' && listener.toString().includes('_handleFocusin')) {
                    focusTrapListeners.push({target: this, listener: listener, options: options});
                    return;
                }
                originalAddEventListener.call(this, type, listener, options);
            };
            
            var timeElems = document.querySelectorAll('.timepicker');
            timeElems.forEach(function(timeElem) {
                timeElem.disabled = true;
                timeElem.style.cursor = 'not-allowed';
                timeElem.style.opacity = '0.6';
            });
            
            var dateElems = document.querySelectorAll('.datepicker');
            var dateInstances = M.Datepicker.init(dateElems, {
                format: 'yyyy-mm-dd',
                autoClose: true,
                showClearBtn: true,
                minDate: new Date(),
                i18n: {
                    cancel: 'CANCEL',
                    done: 'OK',
                    clear: 'CLEAR'
                },
                onOpen: function() {
                    this.selectionState = 'initial';
                    document.removeEventListener('focusin', focusTrapHandler);
                },
                onClose: function() {
                    var associatedTimePicker = null;
                    
                    if (this.el.dataset.timepicker) {
                        associatedTimePicker = document.querySelector(this.el.dataset.timepicker);
                    }
                    
                    if (!associatedTimePicker && this.el.id) {
                        var baseId = this.el.id.replace('datePicker', '').replace('Date', '');
                        var possibleTimePickerId = '#timePicker' + baseId;
                        associatedTimePicker = document.querySelector(possibleTimePickerId);
                        
                        if (!associatedTimePicker) {
                            possibleTimePickerId = '#' + baseId + 'Time';
                            associatedTimePicker = document.querySelector(possibleTimePickerId);
                        }
                    }
                    
                    if (!associatedTimePicker) {
                        console.log("No associated timepicker found");
                        return;
                    }
                  
                    // Check if a date was selected or cleared
                    if (this.date && this.selectionState !== 'canceled' && this.selectionState !== 'cleared') {
                        // Enable timepicker
                        associatedTimePicker.disabled = false;
                        associatedTimePicker.style.cursor = 'pointer';
                        associatedTimePicker.style.opacity = '1';
                        
                        setTimeout(function() {
                            var timeInstance = M.Timepicker.getInstance(associatedTimePicker);
                            if (timeInstance) {
                                timeInstance.open();
                            } else {
                                console.error("Could not get timepicker instance");
                            }
                        }, 100);

                    } else {
                        // If date was cleared or canceled, disable timepicker and clear its value
                        associatedTimePicker.disabled = true;
                        associatedTimePicker.style.cursor = 'not-allowed';
                        associatedTimePicker.style.opacity = '0.6';
                        associatedTimePicker.value = '';
                    }
                }
            });
            
            // Update the event listeners for datepicker buttons
            dateElems.forEach(function(dateElem) {
                var instance = M.Datepicker.getInstance(dateElem);
                // Set default selection state
                instance.selectionState = 'initial';
                
                // Override the done method
                var originalDone = instance.done;
                instance.done = function(text, cancel) {
                    this.selectionState = cancel ? 'canceled' : 'confirmed';
                    originalDone.call(this, text, cancel);
                };
                
                // Add event listeners for buttons after they're created
                setTimeout(function() {
                    // Find the modal for this instance
                    var modal = document.querySelector('.datepicker-modal');
                    if (!modal) return;
                    
                    // Handle the clear button
                    var clearBtn = modal.querySelector('.datepicker-clear');
                    if (clearBtn) {
                        clearBtn.addEventListener('click', function() {
                            instance.selectionState = 'cleared';
                        });
                    }
                    
                    // Handle the cancel button
                    var cancelBtn = modal.querySelector('.datepicker-cancel');
                    if (cancelBtn) {
                        cancelBtn.addEventListener('click', function() {
                            instance.selectionState = 'canceled';
                        });
                    }
                    
                    // Handle the done button
                    var doneBtn = modal.querySelector('.datepicker-done');
                    if (doneBtn) {
                        doneBtn.addEventListener('click', function() {
                            instance.selectionState = 'confirmed';
                        });
                    }
                }, 300);
                
                // Add a click event listener to the datepicker input to reset the selection state
                dateElem.addEventListener('click', function() {
                    var instance = M.Datepicker.getInstance(this);
                    if (instance) {
                        instance.selectionState = 'initial';
                        console.log("Reset selectionState to initial on click");
                    }
                });
            });
            
            // Initialize time picker
            var timeInstances = M.Timepicker.init(timeElems, {
                twelveHour: true,
                vibrate: true,
                autoClose: true,
                showClearBtn: true,
                container: 'body',
                defaultTime: '12:00',
                doneText: 'OK',
                cancelText: 'CANCEL',
                dialBackgroundColor: '#f5f5f5',
                accentColor: '#b38bfe'
            });
            
            setTimeout(function() {
                EventTarget.prototype.addEventListener = originalAddEventListener;
            }, 1000);
            
            // Fix positioning and styling for both pickers
            document.addEventListener('click', function(e) {
                const isDateInput = e.target.classList.contains('datepicker');
                const isTimeInput = e.target.classList.contains('timepicker');
                
                // Get all timepicker instances, not just the first one
                const timePickerEls = document.querySelectorAll('.timepicker');
                let activeTimePickerInstance = null;
                
                // Find if any timepicker is currently open
                timePickerEls.forEach(timePickerEl => {
                    const instance = M.Timepicker.getInstance(timePickerEl);
                    if (instance && instance.isOpen) {
                        activeTimePickerInstance = instance;
                    }
                });
                
                // Prevent clicking on disabled timepicker
                if (isTimeInput && e.target.disabled) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
                
                // If any timepicker is open and user clicks datepicker, close timepicker and open datepicker
                if (isDateInput && activeTimePickerInstance) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Close the active timepicker
                    activeTimePickerInstance.close();
                    
                    // Open datepicker after short delay
                    setTimeout(() => {
                        const datePickerInstance = M.Datepicker.getInstance(e.target);
                        if (datePickerInstance) {
                            datePickerInstance.open();
                        }
                    }, 250); // slight delay to allow timepicker to close
                    return;
                }
                
                // If clicking on either picker (and not disabled), adjust modal
                if (isDateInput || (isTimeInput && !e.target.disabled)) {
                    setTimeout(function() {
                        const modal = document.querySelector('.datepicker-modal, .timepicker-modal');
                        if (modal) {
                            modal.style.height = 'auto';
                            centerModal(modal);
                            
                            // Clean up extra elements
                            const extraElements = document.querySelectorAll('.modal-overlay');
                            extraElements.forEach(function(el) {
                                if (el.style.opacity === '0') {
                                    el.remove();
                                }
                            });
                        }
                    }, 100);
                }
            });

            
            function centerModal(modal) {
                modal.style.height = 'auto';
                var windowHeight = window.innerHeight;
                var windowWidth = window.innerWidth;
                var modalHeight = modal.offsetHeight;
                var modalWidth = modal.offsetWidth;
                
                modal.style.top = Math.max(0, (windowHeight - modalHeight) / 2) + 'px';
                modal.style.left = Math.max(0, (windowWidth - modalWidth) / 2) + 'px';
            }

            // Define a dummy focus trap handler that we can remove
            function focusTrapHandler(e) {
                // This is just a placeholder
            }
        }
    });
</script>