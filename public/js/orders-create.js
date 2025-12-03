document.addEventListener('DOMContentLoaded', function() {

    // Sync customer selection to all orders
    document.getElementById('globalCustomer').addEventListener('change', function() {
        const selectedCustomerId = this.value;
        document.querySelectorAll('.order-user-id').forEach(input => {
            input.value = selectedCustomerId;
        });
    });

    // Calculate individual product total
    function calculateProductTotal(card) {
        const quantityInput = card.querySelector('.order-quantity');
        const priceInput = card.querySelector('.order-price');
        
        if (!quantityInput || !priceInput) return;
        
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;
        
        card.setAttribute('data-order-total', total.toFixed(2));
        
        calculateGrandTotal();
    }

    // Calculate grand total
    function calculateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.order-card').forEach(card => {
            const orderTotal = parseFloat(card.getAttribute('data-order-total')) || 0;
            grandTotal += orderTotal;
        });
        document.getElementById('grandTotal').textContent = '$' + grandTotal.toFixed(2);
    }

    // Attach calculation listeners to all product inputs
    function attachCalculationListeners() {
        document.querySelectorAll('.order-card').forEach(card => {
            const quantityInput = card.querySelector('.order-quantity');
            const priceInput = card.querySelector('.order-price');
            
            if (quantityInput && priceInput) {
                quantityInput.removeEventListener('input', handleInput);
                priceInput.removeEventListener('input', handleInput);
                
                quantityInput.addEventListener('input', handleInput);
                priceInput.addEventListener('input', handleInput);
            }
        });
    }

    function handleInput(e) {
        const card = e.target.closest('.order-card');
        calculateProductTotal(card);
    }

    // Initial setup
    attachCalculationListeners();

    // Add new order form
    let orderIndex = 1; 
    document.getElementById('addOrderBtn').addEventListener('click', function() {
        if(orderIndex >= 10) {
            alert('Maximum 10 orders allowed!');
            return;
        }
        
        let formFieldsHtml = document.getElementById('ordersContainer').firstElementChild.cloneNode(true);
        
        // Update header
        const header = formFieldsHtml.querySelector('.card-header h5');
        if (header) {
            header.innerHTML = `<i class="bi bi-cart"></i> Order #${orderIndex + 1}`;
        }
        
        // Update the order index in all input names and clear values
        formFieldsHtml.querySelectorAll('input').forEach(input => {
            if(input.name) {
                input.name = input.name.replace(/\[0\]/, `[${orderIndex}]`);
                if (input.classList.contains('order-user-id')) {
                    // Set customer ID from global selector
                    input.value = document.getElementById('globalCustomer').value || '';
                } else {
                    input.value = '';
                }
            }
        });
        
        // Reset data attribute
        formFieldsHtml.setAttribute('data-order-total', '0');
        
        // Add remove button to the cloned form
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-danger btn-sm mb-3';
        removeBtn.innerHTML = '<i class="bi bi-trash"></i> Remove Order';
        removeBtn.addEventListener('click', function() {
            formFieldsHtml.remove();
            orderIndex--;
            calculateGrandTotal();
            
            // Show add button again if it was hidden
            if(orderIndex < 10) {
                document.getElementById('addOrderBtn').style.display = 'inline-block';
            }
        });
        
        formFieldsHtml.querySelector('.card-body').insertBefore(removeBtn, formFieldsHtml.querySelector('.card-body').firstChild);
        
        document.getElementById('addNewOrderHere').appendChild(formFieldsHtml);
        orderIndex++;
        
        // Hide add button if limit reached
        if(orderIndex >= 10) {
            document.getElementById('addOrderBtn').style.display = 'none';
        }
        
        // Reattach listeners for the new fields
        attachCalculationListeners();
    });

});
