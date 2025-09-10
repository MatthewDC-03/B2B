document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('button[data-id]');
    const hiddenInput = document.getElementById('ratingInput'); // 👈 single hidden inputdocument.addEventListener('DOMContentLoaded', () => {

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
            console.log("Selected rating:", index); // 👈 debug
        });
    });
});

document.getElementById('reviewForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);

    const response = await fetch(form.action, {
        method: 'POST',
        body: data,
        headers: {
            'X-CSRF-TOKEN': data.get('_token'),
            'Accept': 'application/json' // 👈 forces JSON
        }
    });

    const result = await response.json();
    console.log("Server response:", result); // 👈 debug JSON
});

document.getElementById('reviewForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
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
    }
});
