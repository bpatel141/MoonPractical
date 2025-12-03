$(document).ready(function() {
    $('#orders-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.ordersIndexRoute,
        columns: [
            { data: 'customer_name', name: 'customer_name' },
            { data: 'product_name', name: 'product_name' },
            { data: 'quantity', name: 'quantity' },
            { 
                data: 'price', 
                name: 'price',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            { 
                data: 'total_amount', 
                name: 'total_amount',
                render: function(data) {
                    return '<strong>$' + parseFloat(data).toFixed(2) + '</strong>';
                }
            },
            { 
                data: 'created_at', 
                name: 'created_at',
                render: function(data) {
                    return new Date(data).toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                }
            },
            { 
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false,
                className: 'text-center'
            }
        ],
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No orders found. Create your first order!"
        }
    });

    // Delete order with confirmation
    $(document).on('click', '.delete-order', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this order?')) {
            let form = $(this).closest('form');
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    $('#orders-table').DataTable().ajax.reload();
                    // Show success message
                    let alertHtml = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        '<i class="bi bi-check-circle"></i> Order deleted successfully!' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    $('.container .row .col-12').prepend(alertHtml);
                    setTimeout(function() {
                        $('.alert').fadeOut();
                    }, 3000);
                }
            });
        }
    });
});
