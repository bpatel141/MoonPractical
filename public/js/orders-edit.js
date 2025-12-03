document.addEventListener('DOMContentLoaded', function() {

    const fixedCustomerId = document.getElementById('globalCustomerHidden').value;

    function calculateOrderTotal(card) {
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

    // Attach calculation listeners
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
        calculateOrderTotal(card);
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
        
        // Create new order card
        const newOrderCard = document.createElement('div');
        newOrderCard.className = 'order-card card shadow mb-4';
        newOrderCard.setAttribute('data-order-total', '0');
        newOrderCard.innerHTML = `
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cart"></i> Order #${orderIndex + 1} (New)</h5>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-danger btn-sm mb-3 remove-order">
                    <i class="bi bi-trash"></i> Remove Order
                </button>
                
                <input type="hidden" class="order-user-id" name="orders[${orderIndex}][user_id]" value="${fixedCustomerId}">

                <div class="mb-3">
                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" 
                           name="orders[${orderIndex}][product_name]" 
                           placeholder="Enter product name" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control order-quantity" 
                               name="orders[${orderIndex}][quantity]" 
                               min="1" placeholder="Enter quantity" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control order-price" 
                                   name="orders[${orderIndex}][price]" 
                                   step="0.01" min="0" placeholder="0.00" required>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('addNewOrderHere').appendChild(newOrderCard);
        orderIndex++;
        
        // Reattach listeners
        attachCalculationListeners();
    });

    // Remove order handler
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-order')) {
            e.target.closest('.order-card').remove();
            calculateGrandTotal();
        }
    });

});
