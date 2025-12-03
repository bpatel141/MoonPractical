<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Management') }}
        </h2>
    </x-slot>

    @section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <!-- Header with Create Button -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Order Management</h2>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create New Order
                    </a>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Orders Table -->
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Orders</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="orders-table" class="table table-hover table-striped align-middle" style="width:100%">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Cusromer Name</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total Amount</th>
                                        <th>Date</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script>
        window.ordersIndexRoute = "{{ route('orders.index') }}";
    </script>
    <script src="{{ asset('js/orders-index.js') }}"></script>
    @endpush
</x-app-layout>