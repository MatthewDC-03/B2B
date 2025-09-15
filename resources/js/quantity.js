document.addEventListener('DOMContentLoaded', () => {
    const quantityContainers = document.querySelectorAll('.quantity-container');

    quantityContainers.forEach(container => {
        const quantityField = container.querySelector('.quantityField');
        const incrementBtn = container.querySelector('.incrementBtn');
        const decrementBtn = container.querySelector('.decrementBtn');
        const totalSpan = container.querySelector('.totalSpan');
        const totalSpanForCart = container.querySelector('.totalSpanForCart');
        const productPrice = container.querySelector('.productPrice');
        const quantityHidden = document.querySelector('.quantityInput');
        // These exist only in cart context; guard when used on product page
        const row = container.closest('li');
        const isCartContext = !!row;
        const itemCheckboxes = row ? row.querySelector('.item-checkbox') : null;
        const quantitySpanForCart = row ? row.querySelector('.quantitySpanForCart') : null;

        function formatNumber(num) {
            if(totalSpan){
                if (num >= 1000) {
                    return (num / 1000).toFixed(1).replace(/\.0$/, '') + 'k';
                }
            }
            return num.toFixed(2); 
        }

        // Debounce helper so we don't spam the server on rapid clicks
        function debounce(fn, delay = 400) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn.apply(null, args), delay);
            };
        }

        const persistQuantity = debounce((qty) => {
            if (!isCartContext) return;

            const itemId = row?.dataset.itemId;
            const userId = row?.dataset.userId;
            if (!itemId || !userId) return;

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            fetch(`/user/${userId}/cart/items/${itemId}/quantity`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ quantity: qty })
            }).catch(() => {/* silent fail */});
        }, 400);

        function updateTotal() {
            const quantity = parseInt(quantityField.value) || 1;
            const price = parseFloat(productPrice?.value) || 0; 
            const total = quantity * price;
            if (totalSpan) {
                totalSpan.textContent = formatNumber(total);
            }
            if (isCartContext && totalSpanForCart) {
                // Guard each element independently to avoid null errors outside cart context
                if (quantitySpanForCart) {
                    quantitySpanForCart.textContent = quantity;
                }
                totalSpanForCart.textContent = formatNumber(total);
            }

            if (quantityHidden) {
                quantityHidden.value = quantity; 
            }

            if (isCartContext && itemCheckboxes) {
                itemCheckboxes.dataset.price = total.toFixed(2);
                if (itemCheckboxes.checked) {
                    itemCheckboxes.dispatchEvent(new Event('change', { bubbles: true }));
                }
                // Persist to backend so cart remains consistent on refresh
                persistQuantity(quantity);
            }

            console.log(`Quantity: ${quantity}, Price: ${price}, Total: ${total}`);
        }

        incrementBtn.addEventListener('click', () => {
            let value = parseInt(quantityField.value);
            if (isNaN(value) || value < 0) value = 0;
            value++;
            quantityField.value = value;
            console.log(12)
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
