const ongoingButton = document.getElementById('ongoing-button');
const upcomingButton = document.getElementById('upcoming-button');
const completedButton = document.getElementById('completed-button');
const cancelledButton = document.getElementById('cancelled-button');
const emptyMessage = document.getElementById('category-empty-message');

function changeStatus(status) {

    const allButtons = [ongoingButton, upcomingButton, completedButton, cancelledButton];

    allButtons.forEach(button => {
        button.classList.remove('active-status');
        button.classList.add('status');
    })

    status.classList.remove('status');
    status.classList.add('active-status');
}

function hideCard() {
    document.querySelectorAll('.booking-card').forEach(card => card.classList.remove('show-card'));
}

function showcard(currentStatus) {
    document.querySelectorAll(currentStatus).forEach(card => card.classList.add('show-card'));
}

function emptyMessageDisplay(currentStatus) {
    const statusCards = document.querySelectorAll(currentStatus);
    
    if (statusCards.length === 0) {
        emptyMessage.style.display = 'block';
    } else {
        emptyMessage.style.display = 'none';
    }
}

ongoingButton.addEventListener('click', function() {
    changeStatus(ongoingButton);
    hideCard();
    showcard('.Ongoing');
    emptyMessageDisplay('.Ongoing');
});

upcomingButton.addEventListener('click', function() {
    changeStatus(upcomingButton);
    hideCard();
    showcard('.Upcoming');
    emptyMessageDisplay('.Upcoming');
})

completedButton.addEventListener('click', function() {
    changeStatus(completedButton);
    hideCard();
    showcard('.Completed');
    emptyMessageDisplay('.Completed');
})

cancelledButton.addEventListener('click', function() {
    changeStatus(cancelledButton);
    hideCard();
    showcard('.Cancelled');
    emptyMessageDisplay('.Cancelled');
})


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

const reviewPopup = document.getElementById('review-popup');
const closeReview = document.getElementById('close-review');

const leaveReviewButtons = document.querySelectorAll('.leave-review');

leaveReviewButtons.forEach(button => {
    button.addEventListener("click", function(){
        const rideId = button.getAttribute('data-ride-id');
        const driverName = button.getAttribute('data-driver-name');
        const profileName = button.getAttribute('data-profile-pic');
        const pickup = button.getAttribute('data-pickup');
        const destination = button.getAttribute('data-destination');

        document.getElementById('review-ride-id').value = rideId;
        document.getElementById('review-driver-name-title').innerText = driverName;
        document.getElementById('review-driver-profile').innerText = profileName;
        document.getElementById('review-driver-name').innerText = driverName;
        document.getElementById('review-pickup').innerText = pickup;
        document.getElementById('review-destination').innerText = destination;

        reviewPopup.style.display = 'flex';
    });
});

closeReview.addEventListener("click", function(){
    reviewPopup.style.display = 'none';

    document.getElementById('review-text').value = '';
});


const stars = document.querySelectorAll('.star');
const ratingInput = document.getElementById('rating-score');
const rateLabel = document.getElementById('rate-label');

const ratingWords = ["Poor", "Fair", "Good", "Great", "Excellent!"]

let currentClickedStar = 0;

stars.forEach((star, index) => {
    star.addEventListener("mouseover", function(){
        highlightStars(index);
    });

    star.addEventListener("mouseout", function(){
        highlightStars(currentClickedStar - 1);
    });

    star.addEventListener("click", function (){
        currentClickedStar = index + 1;
        ratingInput.value = currentClickedStar;
    });
})

function highlightStars(starToHighlight){
    stars.forEach((star, i) => {
        if (i <= starToHighlight) {
            star.classList.add("active");
        } else {
            star.classList.remove("active");
        }
    });

    if (starToHighlight === -1) {
        rateLabel.innerText = "Tap to rate";
        rateLabel.style.color = "#6B7280";
    } else {
        rateLabel.innerText = ratingWords[starToHighlight];
        rateLabel.style.color = "#F59E0B";
    }
}

ongoingButton.click();


