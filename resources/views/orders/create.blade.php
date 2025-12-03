<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Order') }}
        </h2>
    </x-slot>

    @section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- Back Button and Add Order Button -->
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Orders List
                    </a>
                    <button type="button" class="btn btn-success" id="addOrderBtn">
                        <i class="bi bi-plus-circle"></i> Add Another Order
                    </button>
                </div>

                <form action="{{ route('orders.store') }}" method="POST" id="ordersForm">
                    @csrf
                    
                    <!-- Single Customer Selection for All Orders -->
                    <div class="card shadow mb-4 bg-light">
                        <div class="card-body">
                            <div class="mb-0">
                                <label class="form-label fw-bold">Select Customer for All Orders <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" id="globalCustomer" required>
                                    <option value="" disabled selected>Select a customer</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div id="ordersContainer">
                        <!-- Order 1 (Initial) -->
                        <div class="order-card card shadow mb-4" data-order-total="0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-cart"></i> Order #1</h5>
                            </div>
                            <div class="card-body">
                                <!-- Hidden Customer ID -->
                                <input type="hidden" class="order-user-id" name="orders[0][user_id]">

                                <!-- Product Name -->
                                <div class="mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" 
                                           name="orders[0][product_name]" 
                                           placeholder="Enter product name" required>
                                </div>

                                <div class="row">
                                    <!-- Quantity -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control order-quantity" 
                                               name="orders[0][quantity]" 
                                               min="1" placeholder="Enter quantity" required>
                                    </div>

                                    <!-- Price -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control order-price" 
                                                   name="orders[0][price]" 
                                                   step="0.01" min="0" placeholder="0.00" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="addNewOrderHere"></div>


                    <!-- Grand Total Section -->
                    <div class="card shadow mb-4 bg-light">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="mb-0">Grand Total of All Orders:</h4>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h3 class="mb-0 text-success" id="grandTotal">$0.00</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-4">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Create All Orders
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script src="{{ asset('js/orders-create.js') }}"></script>
    @endpush
</x-app-layout>
