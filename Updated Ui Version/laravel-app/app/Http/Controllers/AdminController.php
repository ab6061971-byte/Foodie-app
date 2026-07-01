<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Middleware is applied in routes file for Laravel 11+
    
    protected function checkAdmin()
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $todayRevenue = Order::where('status', 'delivered')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $recentOrders = Order::latest()->take(10)->get();
        $newOrders = Order::where('status', 'pending')
            ->orWhere('status', 'confirmed')
            ->latest()
            ->take(10)
            ->get();
        $salesData = Order::where('status', 'delivered')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(30)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'todayOrders',
            'totalRevenue',
            'todayRevenue',
            'recentOrders',
            'newOrders',
            'salesData'
        ));
    }

    public function orders()
    {
        $this->checkAdmin();
        $orders = Order::with('rider')->latest()->paginate(20);
        $riders = \App\Models\User::where('role', 'rider')->get();
        return view('admin.orders', compact('orders', 'riders'));
    }

    public function orderHistory()
    {
        $this->checkAdmin();
        $orders = Order::with('rider')->latest()->paginate(20);
        return view('admin.order-history', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $this->checkAdmin();
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        
        // If rider_id is provided, assign the rider
        if ($request->has('rider_id') && $request->rider_id) {
            $order->rider_id = $request->rider_id;
        }
        
        $order->save();

        return redirect()->back()->with('success', 'Order updated successfully');
    }

    public function assignRider(Request $request, $id)
    {
        $this->checkAdmin();
        $order = Order::findOrFail($id);
        $order->rider_id = $request->rider_id;
        $order->save();

        return redirect()->back()->with('success', 'Rider assigned successfully');
    }

    public function menu()
    {
        $this->checkAdmin();
        $menuItems = MenuItem::latest()->get();
        return view('admin.menu', compact('menuItems'));
    }

    public function createMenuItem()
    {
        $this->checkAdmin();
        return view('admin.menu-item-form');
    }

    public function storeMenuItem(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cuisine' => 'required|string',
            'image_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/menu'), $imageName);
            $data['image_url'] = asset('uploads/menu/' . $imageName);
        }

        MenuItem::create($data);

        return redirect()->route('admin.menu')->with('success', 'Menu item created successfully');
    }

    public function editMenuItem($id)
    {
        $this->checkAdmin();
        $menuItem = MenuItem::findOrFail($id);
        return view('admin.menu-item-form', compact('menuItem'));
    }

    public function updateMenuItem(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cuisine' => 'required|string',
            'image_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
        ]);

        $menuItem = MenuItem::findOrFail($id);
        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menuItem->image_url && strpos($menuItem->image_url, 'uploads/menu') !== false) {
                $oldImage = public_path(str_replace(asset(''), '', $menuItem->image_url));
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/menu'), $imageName);
            $data['image_url'] = asset('uploads/menu/' . $imageName);
        }

        $menuItem->update($data);

        return redirect()->route('admin.menu')->with('success', 'Menu item updated successfully');
    }

    public function deleteMenuItem($id)
    {
        $this->checkAdmin();
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        return redirect()->route('admin.menu')->with('success', 'Menu item deleted successfully');
    }

    public function salesMonitoring()
    {
        $this->checkAdmin();
        
        // Only show confirmed and above orders (exclude cancelled and pending)
        // SQLite compatible date queries
        $salesData = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
            ->where('status', '!=', 'cancelled')
            ->selectRaw("date(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as count")
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(30)
            ->get();

        $monthlySales = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
            ->where('status', '!=', 'cancelled')
            ->selectRaw("strftime('%m', created_at) as month, strftime('%Y', created_at) as year, SUM(total_amount) as revenue, COUNT(*) as count")
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        $topItems = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->flatMap(function ($order) {
                return $order->order_items ?? [];
            })
            ->groupBy('name')
            ->map(function ($items) {
                return [
                    'name' => $items->first()['name'] ?? 'Unknown',
                    'quantity' => $items->sum('qty'),
                    'revenue' => $items->sum(function ($item) {
                        return ($item['price'] ?? 0) * ($item['qty'] ?? 0);
                    }),
                ];
            })
            ->sortByDesc('quantity')
            ->take(10)
            ->values();

        // Count delivery and takeaway orders
        $deliveryOrders = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
            ->where('order_type', 'delivery')
            ->where('status', '!=', 'cancelled')
            ->count();
        
        $takeawayOrders = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
            ->where('order_type', 'takeaway')
            ->where('status', '!=', 'cancelled')
            ->count();

        return view('admin.sales-monitoring', compact('salesData', 'monthlySales', 'topItems', 'deliveryOrders', 'takeawayOrders'));
    }

    public function riders()
    {
        $this->checkAdmin();
        $riders = \App\Models\User::where('role', 'rider')->latest()->get();
        return view('admin.riders', compact('riders'));
    }

    public function createRider()
    {
        $this->checkAdmin();
        return view('admin.rider-form');
    }

    public function storeRider(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
        ]);

        // Generate username and password
        $username = strtolower(str_replace(' ', '', $request->name)) . rand(100, 999);
        $password = Str::random(12); // Generate random password

        $rider = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $username,
            'password' => bcrypt($password),
            'role' => 'rider',
        ]);

        return redirect()->route('admin.riders')
            ->with('success', "Rider created successfully! Username: {$username}, Password: {$password}")
            ->with('rider_credentials', [
                'username' => $username,
                'password' => $password,
                'email' => $request->email
            ]);
    }

    public function updateRiderPassword(Request $request, $id)
    {
        $this->checkAdmin();
        $rider = \App\Models\User::where('id', $id)
            ->where('role', 'rider')
            ->firstOrFail();

        $request->validate([
            'password' => 'nullable|string|min:8',
        ]);

        // Generate new password if not provided
        $newPassword = $request->password ?: Str::random(12);
        
        $rider->password = bcrypt($newPassword);
        $rider->save();

        return redirect()->route('admin.riders')
            ->with('success', "Password updated successfully for {$rider->name}")
            ->with('rider_password', $newPassword);
    }

    public function deleteRider($id)
    {
        $this->checkAdmin();
        $rider = \App\Models\User::where('id', $id)
            ->where('role', 'rider')
            ->firstOrFail();

        // Check if rider has any assigned orders
        $assignedOrders = Order::where('rider_id', $id)
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->count();

        if ($assignedOrders > 0) {
            return redirect()->route('admin.riders')
                ->with('error', "Cannot delete rider. They have {$assignedOrders} active order(s) assigned.");
        }

        $riderName = $rider->name;
        $rider->delete();

        return redirect()->route('admin.riders')
            ->with('success', "Rider '{$riderName}' deleted successfully");
    }

    public function feedbacks()
    {
        $this->checkAdmin();
        $feedbacks = Feedback::with('order')->latest()->paginate(20);
        return view('admin.feedbacks', compact('feedbacks'));
    }

    public function approveFeedback($id)
    {
        $this->checkAdmin();
        $feedback = Feedback::findOrFail($id);
        $feedback->is_approved = true;
        $feedback->is_visible = true;
        $feedback->save();
        return redirect()->back()->with('success', 'Feedback approved and made visible');
    }

    public function hideFeedback($id)
    {
        $this->checkAdmin();
        $feedback = Feedback::findOrFail($id);
        $feedback->is_visible = false;
        $feedback->save();
        return redirect()->back()->with('success', 'Feedback hidden from homepage');
    }

    public function deleteFeedback($id)
    {
        $this->checkAdmin();
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();
        return redirect()->back()->with('success', 'Feedback deleted successfully');
    }
}
