const plusButton = document.getElementById("plus-button");
const minusButton = document.getElementById("minus-button");
const seatDisplay = document.getElementById("seat-display");
const seatSelected = document.getElementById("seats-selected");
const totalPrice = document.getElementById("total-price");
const seatInput = document.getElementById("input-seats");

const pricePerSeat = parseFloat(document.getElementById("price-per-seat").innerText.replace("RM", "").trim());
const highwayFee = parseFloat(document.getElementById("highway-fee").innerText.replace("RM", "").trim());
const maxSeats = parseFloat(document.getElementById("available-seats").innerText);

let currentSeat = 1;

plusButton.addEventListener("click", function() {
    if (currentSeat < maxSeats) {
        currentSeat++;
        seatDisplay.innerText = currentSeat;
        seatSelected.innerText = currentSeat;
        seatInput.value = currentSeat;
        totalPrice.innerText = "RM" + " " + ((pricePerSeat * currentSeat) + highwayFee).toFixed(2);
    }
    
    if (currentSeat === maxSeats) {
        plusButton.classList.add('restricted');
    } else {
        plusButton.classList.remove('restricted');
    }

    minusButton.classList.remove('restricted');
});

minusButton.addEventListener("click", function() {
    if (currentSeat > 1) {
        currentSeat--;
        seatDisplay.innerText = currentSeat;
        seatSelected.innerText = currentSeat;
        seatInput.value = currentSeat;
        totalPrice.innerText = "RM" + " " + ((pricePerSeat * currentSeat) + highwayFee).toFixed(2);
    }

    if (currentSeat === 1) {
        minusButton.classList.add('restricted');
    } else {
        minusButton.classList.remove('restricted');
    }

    plusButton.classList.remove('restricted');
});