<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RiderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

// API routes for React frontend
Route::get('/api/feedbacks', function () {
    try {
        return response()->json(
            \App\Models\Feedback::where('is_visible', true)
                ->where('is_approved', true)
                ->latest()
                ->take(6)
                ->get()
                ->map(fn ($f) => [
                    'id' => $f->id,
                    'customer_name' => $f->customer_name,
                    'rating' => $f->rating,
                    'feedback' => $f->feedback,
                    'created_at' => $f->created_at->format('M d, Y'),
                ])
        );
    } catch (\Exception $e) {
        return response()->json([]);
    }
})->name('api.feedbacks');

Route::get('/api/orders', function (\Illuminate\Http\Request $request) {
    $email = $request->input('email');
    if (!$email) {
        return response()->json(['orders' => []], 400);
    }

    $orders = \App\Models\Order::where('customer_email', $email)
        ->with('feedback')
        ->latest()
        ->take(20)
        ->get()
        ->map(fn ($o) => [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'status' => $o->status,
            'total_amount' => $o->total_amount,
            'order_type' => $o->order_type,
            'payment_method' => $o->payment_method,
            'delivery_address' => $o->delivery_address,
            'customer_phone' => $o->customer_phone,
            'order_items' => $o->order_items,
            'created_at' => $o->created_at->format('M d, Y h:i A'),
            'feedback' => $o->feedback ? [
                'rating' => $o->feedback->rating,
                'feedback' => $o->feedback->feedback,
            ] : null,
        ]);

    return response()->json(['orders' => $orders]);
})->name('api.orders');

$spa = fn () => view('spa');

// Public routes — React SPA
Route::get('/', $spa)->name('index');

Route::get('/menu', $spa)->name('menu');

// API endpoint to get menu items (for frontend)
Route::get('/api/menu-items', function () {
    $menuItems = Cache::remember('api.menu_items_available', 300, function () {
        return \App\Models\MenuItem::where('is_available', true)
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'desc' => $item->description ?? '',
                    'price' => (float) $item->price,
                    'cuisine' => strtolower($item->cuisine),
                    'img' => $item->image_url ?? 'https://via.placeholder.com/300x200?text=No+Image'
                ];
            });
    });

    return response()->json($menuItems)
        ->header('Cache-Control', 'public, max-age=60');
})->name('api.menu-items');

// API endpoint to check if delivery is available
Route::get('/api/delivery-available', function () {
    $availableRiders = \App\Models\User::where('role', 'rider')
        ->where('is_available', true)
        ->count();
    
    return response()->json([
        'available' => $availableRiders > 0,
        'rider_count' => $availableRiders
    ]);
})->name('api.delivery-available');

Route::get('/cart', $spa)->name('cart');

Route::get('/login', $spa)->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isRider()) {
            return redirect()->route('rider.dashboard');
        }
        
        return redirect()->route('index');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::get('/signup', $spa)->name('signup');

Route::get('/forgot-password', $spa)->name('forgot-password');

Route::post('/signup', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'customer',
    ]);

    Auth::login($user);

    return redirect()->route('index');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('index');
})->name('logout');

Route::get('/logout', function () {
    // Handle Supabase logout via GET (for JavaScript)
    return redirect()->route('index');
})->name('logout.get');

Route::get('/checkout', $spa)->name('checkout');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/api/orders/{id}/feedback', [OrderController::class, 'submitFeedbackApi'])->name('api.orders.feedback');
Route::get('/my-orders', $spa)->name('my-orders');
Route::get('/favorites', $spa)->name('favorites');
Route::post('/orders/{id}/feedback', [OrderController::class, 'submitFeedback'])->name('orders.feedback');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', function () {
        return view('admin.login');
    })->name('login');
    
    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            
            Auth::logout();
            return back()->withErrors([
                'email' => 'Access denied. Admin account required.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    });
    
    // Protected admin routes - require authentication and admin role
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/order-history', [AdminController::class, 'orderHistory'])->name('order-history');
        Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::post('/orders/{id}/assign-rider', [AdminController::class, 'assignRider'])->name('orders.assign-rider');
        Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
        Route::get('/menu/create', [AdminController::class, 'createMenuItem'])->name('menu.create');
        Route::post('/menu', [AdminController::class, 'storeMenuItem'])->name('menu.store');
        Route::get('/menu/{id}/edit', [AdminController::class, 'editMenuItem'])->name('menu.edit');
        Route::post('/menu/{id}', [AdminController::class, 'updateMenuItem'])->name('menu.update');
        Route::post('/menu/{id}/delete', [AdminController::class, 'deleteMenuItem'])->name('menu.delete');
        Route::get('/riders', [AdminController::class, 'riders'])->name('riders');
        Route::get('/riders/create', [AdminController::class, 'createRider'])->name('riders.create');
        Route::post('/riders', [AdminController::class, 'storeRider'])->name('riders.store');
        Route::post('/riders/{id}/password', [AdminController::class, 'updateRiderPassword'])->name('riders.update-password');
        Route::post('/riders/{id}/delete', [AdminController::class, 'deleteRider'])->name('riders.delete');
        Route::get('/sales', [AdminController::class, 'salesMonitoring'])->name('sales');
        Route::get('/feedbacks', [AdminController::class, 'feedbacks'])->name('feedbacks');
        Route::post('/feedbacks/{id}/approve', [AdminController::class, 'approveFeedback'])->name('feedbacks.approve');
        Route::post('/feedbacks/{id}/hide', [AdminController::class, 'hideFeedback'])->name('feedbacks.hide');
        Route::post('/feedbacks/{id}/delete', [AdminController::class, 'deleteFeedback'])->name('feedbacks.delete');
    });
});

// Rider routes
Route::prefix('rider')->name('rider.')->group(function () {
    Route::get('/login', function () {
        return view('rider.login');
    })->name('login');
    
    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            if ($user->isRider()) {
                return redirect()->route('rider.dashboard');
            }
            
            Auth::logout();
            return back()->withErrors([
                'email' => 'Access denied. Rider account required.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    });
    
    // Protected rider routes - require authentication and rider role
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [RiderController::class, 'dashboard'])->name('dashboard');
        Route::post('/toggle-availability', [RiderController::class, 'toggleAvailability'])->name('toggle-availability');
        Route::post('/orders/{id}/accept', [RiderController::class, 'acceptOrder'])->name('orders.accept');
        Route::post('/orders/{id}/status', [RiderController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::post('/orders/{id}/delivered', [RiderController::class, 'markDelivered'])->name('orders.delivered');
    });
});
