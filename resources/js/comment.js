document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('button[data-id]');
    const hiddenInput = document.getElementById('ratingInput'); // single hidden input

    buttons.forEach(button => {
        const stars = button.querySelectorAll('.star-span svg path');

        button.addEventListener('click', (e) => {
            const clickedStar = e.target.closest('.star-span');
            let index = clickedStar ? parseInt(clickedStar.dataset.index) : stars.length;

            if (isNaN(index)) index = stars.length; // fallback to full

            // Reset all stars across all buttons
            document.querySelectorAll('.star-span svg path').forEach(star => {
                star.setAttribute('fill', '#5B5B5B');
            });

            // Fill stars only for the clicked button
            stars.forEach((star, i) => {
                star.setAttribute('fill', i < index ? '#2563EB' : '#5B5B5B');
            });

            // Update single hidden input value
            hiddenInput.value = index;
            console.log("Selected rating:", index); // debug
        });
    });
});

let reviewSubmitting = false;

document.getElementById('reviewForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    if (reviewSubmitting) return;
    reviewSubmitting = true;

    const submitBtn = form.querySelector('button[type="submit"], [type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.dataset.originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline-block align-middle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">\
  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>\
  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>\
</svg><span class="align-middle">Sending...</span>';
    }

    const data = new FormData(form);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-TOKEN': data.get('_token'),
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            // Display success message
            const successDiv = document.getElementById('success-message');
            if (successDiv) {
                successDiv.textContent = result.message;
                successDiv.classList.remove('hidden');

                // Hide after 5 seconds
                setTimeout(() => {
                    successDiv.classList.add('hidden');
                    successDiv.textContent = '';
                }, 5000);
            }

            // Reset hidden input and stars
            document.getElementById('ratingInput').value = 0;
            document.querySelectorAll('.star-span svg path')
                    .forEach(star => star.setAttribute('fill', '#5B5B5B'));

            // Reset textarea
            const textarea = form.querySelector('textarea');
            if (textarea) textarea.value = '';
        }

    } catch (error) {
        console.error('Error submitting review:', error);
    } finally {
        // Restore button UI and allow future submissions
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-70', 'cursor-not-allowed');
            submitBtn.removeAttribute('aria-busy');
            if (submitBtn.dataset.originalText) {
                submitBtn.innerHTML = submitBtn.dataset.originalText;
            }
        }
        reviewSubmitting = false;
    }
});
