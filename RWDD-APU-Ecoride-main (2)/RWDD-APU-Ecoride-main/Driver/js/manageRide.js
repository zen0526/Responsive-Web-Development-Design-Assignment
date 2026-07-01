
document.addEventListener('DOMContentLoaded', () => {
    const pageRoot = document.querySelector('.page_manageRide');
    const initialPricePerSeat = document.getElementById('displayInitialPrice');
    const passengers = document.querySelectorAll('.mR-passengers-card');
    const tollPriceForm = document.querySelector('.tollPriceInput-section');
    const tollPrice_field = document.querySelector('.tollPrice-field');
    const buttonSaveTollPrice = document.querySelector('.button-save-tollPrice');

    const displayTollSplit = document.getElementById('displayTollSplit');
    const displayFinalPrice = document.getElementById('displayFinalPrice');
    const displayTotalPrice = document.getElementById('displayTotalPrice');
    const displayPriceReceived = document.getElementById('displayPriceReceived');

    const paymentToggleButtons = document.querySelectorAll('.togglePayment-checkbox');
    const paymentStatusValue = document.querySelector('.paymentStatus .paymentDetails-info-row-data');
    
    const manageRideForms = document.querySelectorAll('.manageRide-buttons');

    var passengerCount = 0;
    var totalSeatsTaken = 0;

    passengers.forEach(passenger => {
        const text_seatsTaken = passenger.querySelector('.mR-passengers-card-Seats-taken')?.innerText;
        const seatsTaken = parseInt(text_seatsTaken) || 0;

        totalSeatsTaken += seatsTaken;

        passengerCount += 1;
    });

    function parseCurrencyValue(text) {
        // For the text or any blanks, delete everything that is not a number/dot
        // parseFloat turns the text into float
        // Returns 0 in case of any error
        return parseFloat((text || '').replace(/[^0-9.]/g, '')) || 0;
    }

    function calculatePayments() {
        var finalPrice_perSeat = 0;
        var totalPrice = 0;

        const text_tollPrice = tollPrice_field?.value || '';
        const tollPrice_total = parseCurrencyValue(text_tollPrice);
        const tollPrice_perSeat = totalSeatsTaken > 0 ? (tollPrice_total / totalSeatsTaken) : 0;

        const initialPrice = parseCurrencyValue(initialPricePerSeat?.innerText || '0');
        finalPrice_perSeat = initialPrice + tollPrice_perSeat;
        totalPrice = finalPrice_perSeat * totalSeatsTaken;

        if (displayTollSplit) {
            displayTollSplit.innerText = `${tollPrice_perSeat.toFixed(2)}`;
        }
        if (displayFinalPrice) {
            displayFinalPrice.innerText = `${finalPrice_perSeat.toFixed(2)}`;
        }
        if (displayTotalPrice) {
            displayTotalPrice.innerText = `${totalPrice.toFixed(2)}`;
        }

        passengers.forEach(passenger => {
            const display_passengerTotalPrice = passenger.querySelector('.mR-passengers-card-totalPrice-value');
            const text_seatsTaken = passenger.querySelector('.mR-passengers-card-Seats-taken')?.innerText;
            const seatsTaken = parseInt(text_seatsTaken) || 0;
            const passengerTotalPrice = finalPrice_perSeat * seatsTaken;

            if (display_passengerTotalPrice) {
                display_passengerTotalPrice.innerText = `${passengerTotalPrice.toFixed(2)}`;
            }
        });

        updatePaymentSummary();
    }

    function updatePaymentSummary() {
        var totalReceived = 0;
        var paidCount = 0;

        passengers.forEach(passenger => {
            const toggleBtn = passenger.querySelector('.togglePayment-checkbox');
            const passengerTotalPriceText = passenger.querySelector('.mR-passengers-card-totalPrice-value')?.innerText;
            const passengerTotalPrice = parseCurrencyValue(passengerTotalPriceText);

            if (toggleBtn?.checked) {
                paidCount += 1;
                totalReceived += passengerTotalPrice;
            }
        });

        if (displayPriceReceived) {
            displayPriceReceived.innerText = `${totalReceived.toFixed(2)}`;
        }

        if (!paymentStatusValue) {
            return;
        }

        if (paidCount === 0) {
            paymentStatusValue.innerText = 'Not Paid';
            paymentStatusValue.style.color = '';
        } else if (paidCount === passengerCount) {
            paymentStatusValue.innerText = 'Fully Paid';
            paymentStatusValue.style.color = 'var(--primary-green)';
        } else {
            paymentStatusValue.innerText = 'Partially Paid';
            paymentStatusValue.style.color = '';
        }
    }

    function updatePaymentSummary_forCompletedCancelledRides() {
        var totalReceived = 0;
        var paidCount = 0;

        passengers.forEach(passenger => {
            const paymentStatus = passenger.querySelector('.mR-passengers-paymentStatus');
            const passengerTotalPriceText = passenger.querySelector('.mR-passengers-card-totalPrice-value')?.innerText;
            const passengerTotalPrice = parseCurrencyValue(passengerTotalPriceText);

            if (paymentStatus && (paymentStatus.innerText).trim().toLowerCase() === 'paid') {
                paidCount += 1;
                totalReceived += passengerTotalPrice;
            }
        });

        if (displayPriceReceived) {
            displayPriceReceived.innerText = `${totalReceived.toFixed(2)}`;
        }

        if (!paymentStatusValue) {
            return;
        }

        if (paidCount === 0) {
            paymentStatusValue.innerText = 'Not Paid';
            paymentStatusValue.style.color = '';
        } else if (paidCount === passengerCount) {
            paymentStatusValue.innerText = 'Fully Paid';
            paymentStatusValue.style.color = 'var(--primary-green)';
        } else {
            paymentStatusValue.innerText = 'Partially Paid';
            paymentStatusValue.style.color = '';
        }
    }


    tollPriceForm?.addEventListener('submit', () => {
        calculatePayments();
    });


    tollPrice_field?.addEventListener('input', calculatePayments);

    // Execute function when any payment toggleButton is toggled
    paymentToggleButtons.forEach(toggleButton => {
        toggleButton.addEventListener('change', () => {
            updatePaymentSummary();
        });
    });

    // Before completing/cancelling, pass passenger payment statuses to PHP.
    manageRideForms.forEach(form => {
        form.addEventListener('submit', () => {
            const hiddenStatusField = form.querySelector('input[name="payment_status_map"]');

            if (!hiddenStatusField) {
                return;
            }

            const statusMap = {};

            passengers.forEach(passenger => {
                const passengerId = passenger.getAttribute('data-passenger-id');
                const toggleBtn = passenger.querySelector('.togglePayment-checkbox');

                if (!passengerId || !toggleBtn) {
                    return;
                }

                statusMap[passengerId] = toggleBtn.checked ? 'paid' : 'not paid';
            });

            hiddenStatusField.value = JSON.stringify(statusMap);
        });
    });


    // Initialize values
    calculatePayments();
    updatePaymentSummary();
    if (document.querySelector('.mR-passengers-paymentStatus')) {
        updatePaymentSummary_forCompletedCancelledRides();
    }

});

