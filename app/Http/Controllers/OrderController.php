<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            //fetch data for datatables
            $orders = Order::with('user')->get();
            return DataTables::of($orders)
                ->editColumn('customer_name', function (Order $Order) {
                    return $Order->user ? $Order->user->name : '-';
                })
                ->addColumn('action', function (Order $order) {
                    $viewBtn = '<a href="' . route('orders.show', $order->id) . '" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>';
                    
                    $editBtn = '<a href="' . route('orders.edit', $order->id) . '" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>';
                    
                    $deleteBtn = '<form action="' . route('orders.destroy', $order->id) . '" method="POST" class="d-inline delete-form">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    <button type="button" class="btn btn-sm btn-danger delete-order" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>';
                    
                    return '<div class="btn-group" role="group">' . $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('orders.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $users = User::where('role', 'user')->get();
            return view('orders.create', compact('users'));
        } catch (\Throwable $th) {
            Log::error('Error creating order: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to return view for create order: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        try {
            $validatedData = $request->validated();
            
            // Log the incoming data structure for debugging
            Log::info('Incoming Orders Data:', $validatedData);
            
            // Check if multiple orders
            if (isset($validatedData['orders'])) {
                $createdCount = 0;
                
                foreach ($validatedData['orders'] as $orderData) {
                    // Calculate total_amount
                    $orderData['total_amount'] = $orderData['quantity'] * $orderData['price'];
                    
                    Order::create($orderData);
                    $createdCount++;
                }
                
                return redirect()->route('orders.index')
                    ->with('success', $createdCount . ' order(s) created successfully.');
            }
            
            // Single order creation (fallback)
            $validatedData['total_amount'] = $validatedData['quantity'] * $validatedData['price'];
            Order::create($validatedData);
            
            return redirect()->route('orders.index')->with('success', 'Order created successfully.');   
        } catch (\Throwable $th) {
            Log::error('Error creating order: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to create order: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $order = Order::with('user')->findOrFail($id);
            return view('orders.show', compact('order'));
        }catch(\Throwable $th){
            Log::error('Error showing order: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to show order: ' . $th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $order = Order::findOrFail($id);
            $users = User::where('role', 'user')->get();
            return view('orders.edit', compact('order', 'users'));
        } catch (\Throwable $th) {
            Log::error('Error editing order: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to return view for edit order: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderRequest $request, string $id)
    {
        try {
            $validatedData = $request->validated();
                    
            if (isset($validatedData['orders'])) {
                $updatedCount = 0;
                $createdCount = 0;
                
                foreach ($validatedData['orders'] as $orderData) {
                    $orderData['total_amount'] = $orderData['quantity'] * $orderData['price'];
                    
                    if (isset($orderData['id'])) {
                        $order = Order::findOrFail($orderData['id']);
                        $order->update($orderData);
                        $updatedCount++;
                    } else {
                        Order::create($orderData);
                        $createdCount++;
                    }
                }
                
                $message = '';
                if ($updatedCount > 0) {
                    $message .= $updatedCount . ' order(s) updated';
                }
                if ($createdCount > 0) {
                    $message .= ($message ? ' and ' : '') . $createdCount . ' order(s) created';
                }
                $message .= ' successfully.';
                
                return redirect()->route('orders.index')->with('success', $message);
            }
            
            $order = Order::findOrFail($id);
            $validatedData['total_amount'] = $validatedData['quantity'] * $validatedData['price'];
            $order->update($validatedData);
            
            return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
        } catch (\Throwable $th) {
            Log::error('Error updating order: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to update order: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();
            
            return response()->json(['success' => true, 'message' => 'Order deleted successfully.']);
        } catch (\Throwable $th) {
            Log::error('Error deleting order: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete order.'], 500);
        }
    }
}
