<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiderController extends Controller
{
    // Middleware is applied in routes file for Laravel 11+
    
    protected function checkRider()
    {
        if (!Auth::user() || !Auth::user()->isRider()) {
            abort(403, 'Unauthorized access');
        }
    }

    public function dashboard()
    {
        $this->checkRider();
        $rider = Auth::user();
        
        // Show all assigned orders (not just ready/out_for_delivery)
        $assignedOrders = Order::where('rider_id', Auth::id())
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->latest()
            ->get();

        $completedOrders = Order::where('rider_id', Auth::id())
            ->where('status', 'delivered')
            ->latest()
            ->take(10)
            ->get();

        $availableOrders = Order::whereIn('status', ['ready', 'confirmed', 'preparing'])
            ->where('order_type', 'delivery')
            ->whereNull('rider_id')
            ->latest()
            ->get();

        return view('rider.dashboard', compact('assignedOrders', 'completedOrders', 'availableOrders', 'rider'));
    }

    public function toggleAvailability(Request $request)
    {
        $this->checkRider();
        $rider = Auth::user();
        $rider->is_available = $request->input('is_available', false);
        $rider->save();

        return response()->json([
            'success' => true,
            'is_available' => $rider->is_available,
            'message' => $rider->is_available ? 'You are now available' : 'You are now unavailable'
        ]);
    }

    public function acceptOrder($id)
    {
        $this->checkRider();
        $order = Order::findOrFail($id);
        
        if ($order->status !== 'ready' || $order->rider_id !== null) {
            return redirect()->back()->with('error', 'Order is not available for assignment');
        }

        $order->rider_id = Auth::id();
        $order->status = 'out_for_delivery';
        $order->save();

        return redirect()->back()->with('success', 'Order accepted successfully');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $this->checkRider();
        $order = Order::where('id', $id)
            ->where('rider_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,out_for_delivery,delivered',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    public function markDelivered($id)
    {
        $this->checkRider();
        $order = Order::where('id', $id)
            ->where('rider_id', Auth::id())
            ->firstOrFail();

        $order->status = 'delivered';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as delivered');
    }
}
