<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * OrderController
 * 
 * NOTE: All order data is stored in the local Laravel database.
 * Supabase is ONLY used for user authentication (login/signup).
 * The user's email from Supabase session is passed to link orders to users.
 */
class OrderController extends Controller
{
    /**
     * Store a new order in the local Laravel database
     * customer_email comes from Supabase session (frontend passes it)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'nullable|email', // Email from Supabase auth session
                'customer_phone' => 'required|string',
                'delivery_address' => 'nullable|string', // Optional for takeaway
                'payment_method' => 'required|in:cod,card',
                'order_type' => 'required|in:delivery,takeaway',
                'order_items' => 'required|array|min:1',
                'total_amount' => 'required|numeric|min:0',
            ]);

            // Validate delivery address for delivery orders
            if ($request->order_type === 'delivery' && empty($request->delivery_address)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Delivery address is required for delivery orders'
                ], 422);
            }

            // Store order in local Laravel database
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address ?? 'Takeaway',
                'payment_method' => $request->payment_method,
                'order_type' => $request->order_type ?? 'delivery', // Default to delivery if not provided
                'total_amount' => $request->total_amount,
                'order_items' => $request->order_items,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'order' => $order,
                'message' => 'Order placed successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error: ' . implode(', ', $e->errors()),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Order placement error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error placing order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get orders for the authenticated user from local Laravel database
     * User email comes from Supabase session (frontend passes it as query parameter)
     */
    public function myOrders(Request $request)
    {
        // Get user email from request (passed from frontend Supabase session)
        $userEmail = $request->input('email');
        
        if (!$userEmail) {
            return redirect()->route('login')->with('error', 'Please login to view your orders');
        }

        // Fetch orders from local Laravel database (not Supabase)
        $orders = Order::where('customer_email', $userEmail)
            ->latest()
            ->paginate(10);

        // Load menu items to get images and details
        $menuItems = \App\Models\MenuItem::all()->keyBy('id');
        
        // Load feedbacks for orders
        $orderIds = $orders->pluck('id');
        $feedbacks = Feedback::whereIn('order_id', $orderIds)->get()->keyBy('order_id');
        
        // Attach feedbacks to orders
        foreach ($orders as $order) {
            $order->feedback = $feedbacks->get($order->id);
        }

        // If no orders, still show the page with empty state
        return view('my-orders', compact('orders', 'userEmail', 'menuItems'));
    }

    public function submitFeedback(Request $request, $orderId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($orderId);
        
        // Check if feedback already exists
        if ($order->feedback) {
            return redirect()->back()->with('error', 'Feedback already submitted for this order');
        }

        Feedback::create([
            'order_id' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'rating' => $request->rating,
            'feedback' => $request->feedback,
            'is_approved' => false,
            'is_visible' => false,
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback! It will be reviewed by admin.');
    }

    /**
     * JSON API for React SPA — submit order feedback
     */
    public function submitFeedbackApi(Request $request, $orderId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($orderId);

        if ($order->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Feedback already submitted for this order',
            ], 422);
        }

        $feedback = Feedback::create([
            'order_id' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'rating' => $request->rating,
            'feedback' => $request->feedback,
            'is_approved' => false,
            'is_visible' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your feedback! It will be reviewed by admin.',
            'feedback' => $feedback,
        ]);
    }
}
