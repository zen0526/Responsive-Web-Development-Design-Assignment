function openReviewModal(button) {
    const modal = document.getElementById('reviewModal');
    const contentBox = document.getElementById('modalReviewContent');
    
    const reviews = JSON.parse(button.getAttribute('data-reviews'));
    
    contentBox.innerHTML = '';

    if (reviews.length === 0) {
        contentBox.innerHTML = '<p style="color: #94a3b8; text-align: center; padding: 20px;">No reviews for this ride yet.</p>';
    } else {
        reviews.forEach(rev => {
            contentBox.innerHTML += `
                <div class="review-item">
                    <div class="review-user">
                        <strong style="font-size: 15px; color: #1e293b;">${rev.passengers_name}</strong>
                        <span class="review-rating">Rating: ${rev.reviews_rating}/5</span>
                    </div>
                    <p style="margin-top: 5px;">${rev.reviews_comment}</p>
                    <div class="review-divider" style="height: 1px; background: #f1f5f9; margin: 15px 0;"></div>
                </div>
            `;
        });
    }
    modal.style.display = 'block';
}

function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

window.addEventListener('click', function(event) {
    const modal = document.getElementById('reviewModal');
    if (event.target === modal) {
        closeReviewModal();
    }
});
