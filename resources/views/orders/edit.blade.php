<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Order') }}
        </h2>
    </x-slot>

    @section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Orders List
                    </a>
                    <button type="button" class="btn btn-success" id="addOrderBtn">
                        <i class="bi bi-plus-circle"></i> Add Another Order
                    </button>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('orders.update', $order->id) }}" method="POST" id="ordersForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Single Customer Selection for All Orders -->
                    <div class="card shadow mb-4 bg-light">
                        <div class="card-body">
                            <div class="mb-0">
                                <label class="form-label fw-bold">Customer (Cannot be changed) <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" id="globalCustomer" disabled>
                                    <option value="" disabled>Select a customer</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $order->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="globalCustomerHidden" value="{{ $order->user_id }}">
                            </div>
                        </div>
                    </div>
                    
                    <div id="ordersContainer">
                        <div class="order-card card shadow mb-4" data-order-total="{{ $order->total_amount }}">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="bi bi-cart"></i> Order #1 (ID: {{ $order->id }})</h5>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="orders[0][id]" value="{{ $order->id }}">
                                <input type="hidden" class="order-user-id" name="orders[0][user_id]" value="{{ $order->user_id }}">

                                <div class="mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" 
                                           name="orders[0][product_name]" 
                                           value="{{ old('orders.0.product_name', $order->product_name) }}"
                                           placeholder="Enter product name" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control order-quantity" 
                                               name="orders[0][quantity]" 
                                               value="{{ old('orders.0.quantity', $order->quantity) }}"
                                               min="1" placeholder="Enter quantity" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control order-price" 
                                                   name="orders[0][price]" 
                                                   value="{{ old('orders.0.price', $order->price) }}"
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
                                    <h3 class="mb-0 text-success" id="grandTotal">${{ number_format($order->total_amount, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-4">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="bi bi-check-circle"></i> Update All Orders
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script src="{{ asset('js/orders-edit.js') }}"></script>
    @endpush
</x-app-layout>
