// My Rides Status Button
document.addEventListener('DOMContentLoaded', () => {
    const button_ongoing = document.getElementById('status-btn-ongoing');
    const button_upcoming = document.getElementById('status-btn-upcoming');
    const button_completed = document.getElementById('status-btn-completed');
    const button_cancelled = document.getElementById('status-btn-cancelled');

    const statusButtons = [button_ongoing,button_upcoming,button_completed,button_cancelled];

    const myRides_cardContainer_ongoing = document.querySelector('.myRides-card-container.ongoing');
    const myRides_cardContainer_upcoming = document.querySelector('.myRides-card-container.upcoming');
    const myRides_cardContainer_completed = document.querySelector('.myRides-card-container.completed');
    const myRides_cardContainer_cancelled = document.querySelector('.myRides-card-container.cancelled');

    const myRides_cardContainers = [myRides_cardContainer_ongoing, myRides_cardContainer_upcoming, myRides_cardContainer_completed, myRides_cardContainer_cancelled];

    statusButtons.forEach(button => {
        button.addEventListener("click", function() {
            // 1. Remove class="active" from all buttons
            statusButtons.forEach(btn => btn.classList.remove('active'));
            myRides_cardContainers.forEach(container => container.classList.add('hidden'));
            
            // 2. Add active class to the clicked button
            this.classList.add("active");
            switch(button){
                case button_ongoing:
                    myRides_cardContainer_ongoing.classList.remove('hidden');
                    break;
                case button_upcoming:
                    myRides_cardContainer_upcoming.classList.remove('hidden');
                    break;
                case button_completed:
                    myRides_cardContainer_completed.classList.remove('hidden');
                    break;
                case button_cancelled:
                    myRides_cardContainer_cancelled.classList.remove('hidden');
                    break;
            }
        });
    });
});
