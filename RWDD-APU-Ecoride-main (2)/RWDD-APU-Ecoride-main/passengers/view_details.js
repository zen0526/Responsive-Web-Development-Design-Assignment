let currentRideToCancel = null;
const confirmationPopup = document.getElementById('cancel-booking');
const closeButton = document.getElementById('close-button');
const confirmButton = document.getElementById('confirm-button');

function confirmCancel(rideID) {
    currentRideToCancel = rideID;
    confirmationPopup.style.display = 'flex';
}

closeButton.addEventListener("click", function(){
    currentRideToCancel = null;
    confirmationPopup.style.display = 'none';
})

confirmButton.addEventListener("click", function(){
    if (currentRideToCancel !== null){
        window.location.href = "cancel_booking.php?ride_id=" + currentRideToCancel;
    }
})