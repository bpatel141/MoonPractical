<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    @section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Back Button -->
                <div class="mb-3">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Orders List
                    </a>
                </div>

                <div class="card shadow">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><i class="bi bi-receipt"></i> Order #{{ $order->id }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5 class="text-muted">Customer Information</h5>
                                <hr>
                                <p><strong>Customer Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                                <p><strong>Customer Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-muted">Order Information</h5>
                                <hr>
                                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>

                        <h5 class="text-muted mt-4">Product Details</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product Name</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $order->product_name }}</td>
                                        <td class="text-center">{{ $order->quantity }}</td>
                                        <td class="text-end">${{ number_format($order->price, 2) }}</td>
                                        <td class="text-end"><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Grand Total:</strong></td>
                                        <td class="text-end"><strong class="text-success fs-5">${{ number_format($order->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>
