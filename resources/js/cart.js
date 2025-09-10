document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast');

    if (toast) {
        // Wait for 5 seconds, then fade out the toast
        setTimeout(() => {
            toast.classList.add('opacity-0'); // Add fade-out effect
            setTimeout(() => {
                toast.remove(); // Remove the toast from the DOM after fade-out
            }, 500); // Wait for the fade-out transition to complete
        }, 5000); // Display for 5 seconds
    }
});