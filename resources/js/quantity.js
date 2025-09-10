document.addEventListener('DOMContentLoaded', () => {
    const quantityContainers = document.querySelectorAll('.quantity-container');

    quantityContainers.forEach(container => {
        const quantityField = container.querySelector('.quantityField');
        const quantitySpanForCart = document.querySelector('.quantitySpanForCart');
        const incrementBtn = container.querySelector('.incrementBtn');
        const decrementBtn = container.querySelector('.decrementBtn');
        const totalSpan = container.querySelector('.totalSpan');
        const totalSpanForCart = container.querySelector('.totalSpanForCart');
        const productPrice = container.querySelector('.productPrice');
        const quantityHidden = document.querySelector('.quantityInput'); // Updated to match the class in cart.blade.php

        function formatNumber(num) {
            if (num >= 1000) {
                return (num / 1000).toFixed(1).replace(/\.0$/, '') + 'k';
            }
            return num.toFixed(2); // keep 2 decimals for numbers below 1000
        }

        function updateTotal() {
            const quantity = parseInt(quantityField.value) || 1;
            const price = parseFloat(productPrice?.value) || 0; // Optional chaining in case productPrice is null
            const total = quantity * price;
            if(totalSpan) {
                totalSpan.textContent = formatNumber(total);
            }
            if(totalSpanForCart) {
                quantitySpanForCart.textContent = quantity;
                totalSpanForCart.textContent = total;
            }

            if (quantityHidden) {
                quantityHidden.value = quantity; // Update the hidden input value
            }

            console.log(`Quantity: ${quantity}, Price: ${price}, Total: ${total}`);
        }

        incrementBtn.addEventListener('click', () => {
            let value = parseInt(quantityField.value);
            if (isNaN(value) || value < 0) value = 0;
            value++;
            quantityField.value = value;
            updateTotal();
        });

        decrementBtn.addEventListener('click', () => {
            let value = parseInt(quantityField.value);
            if (isNaN(value) || value <= 1) value = 1;
            else value--;
            quantityField.value = value;
            updateTotal();
        });

        quantityField.addEventListener('input', updateTotal);

        // Initialize total
        updateTotal();
    });
});
