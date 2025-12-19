// ===================================
// RESERVATION MODAL
// ===================================

document.addEventListener('DOMContentLoaded', function () {
    initReservationModal();
});

function initReservationModal() {
    const modal = document.getElementById('reservation-modal');
    const reservationButtons = document.querySelectorAll('.reservation-btn');
    const closeButton = document.getElementById('close-modal');
    const overlay = modal.querySelector('.reservation-modal__overlay');

    // Open modal when clicking any reservation button
    reservationButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });
    });

    // Close modal when clicking close button
    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    // Close modal when clicking overlay
    if (overlay) {
        overlay.addEventListener('click', closeModal);
    }

    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
}

function openModal() {
    const modal = document.getElementById('reservation-modal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function closeModal() {
    const modal = document.getElementById('reservation-modal');
    modal.classList.remove('active');
    document.body.style.overflow = ''; // Restore scrolling
}
