function openPassengerModal(button) {
    const modal = document.getElementById('passengerModal');
    const contentBox = document.getElementById('modalPassengerContent');
    
    const bookings = JSON.parse(button.getAttribute('data-bookings'));
    
    contentBox.innerHTML = ''; 

    if (bookings.length === 0) {
        contentBox.innerHTML = '<p style="text-align: center; color: #94a3b8; padding: 20px;">No passengers found.</p>';
    } else {
        bookings.forEach(b => {
            let payColor = b.bookings_payment_status === 'Paid' ? '#059669' : '#dc2626';
            let payBg = b.bookings_payment_status === 'Paid' ? '#ecfdf5' : '#fef2f2';
            
            let statusColor = '#64748b';
            if(b.booking_status === 'Accepted') statusColor = '#059669';
            if(b.booking_status === 'Pending') statusColor = '#f59e0b';
            if(b.booking_status === 'Rejected') statusColor = '#dc2626';

            contentBox.innerHTML += `
                <div class="review-item" style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <strong style="font-size: 16px; color: #1e293b;">${b.passengers_name}</strong>
                        <div style="background: ${payBg}; color: ${payColor}; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                            Payment: ${b.bookings_payment_status}
                        </div>
                    </div>
                    <div style="font-size: 13px; color: #475569;">
                        Seats Booked: <b style="color:#1e293b">${b.bookings_seats_booked}</b> &nbsp;|&nbsp; 
                        Booking Status: <b style="color:${statusColor}">${b.booking_status}</b>
                    </div>
                    <div class="review-divider" style="height: 1px; background: #f1f5f9; margin-top: 15px;"></div>
                </div>
            `;
        });
    }
    modal.style.display = 'block';
}

function closePassengerModal() {
    const modal = document.getElementById('passengerModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

window.addEventListener('click', function(event) {
    const modal = document.getElementById('passengerModal');
    if (event.target === modal) {
        closePassengerModal();
    }
});
