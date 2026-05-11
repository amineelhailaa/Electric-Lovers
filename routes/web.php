<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboard;
use App\Http\Controllers\Operator\OrderController as OperatorOrderController;
use App\Http\Controllers\Operator\ChatController as OperatorChatController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/menu', [LandingController::class, 'menu'])->name('menu');
Route::post('/order', [LandingController::class, 'store'])->name('order.store');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Serve Storage Files (Heroku fallback)
|--------------------------------------------------------------------------
*/

Route::get('debug-storage', function () {
    $dir = storage_path('app/public/products');
    if (!is_dir($dir)) {
        return "Directory does not exist: $dir";
    }
    return \Illuminate\Support\Facades\File::allFiles($dir);
});

Route::get('storage/{path}', function ($path) {
    $absolutePath = storage_path('app/public/' . $path);
    if (!file_exists($absolutePath)) {
        abort(404);
    }
    
    $mimeType = \Illuminate\Support\Facades\File::mimeType($absolutePath);
    
    return response()->file($absolutePath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000'
    ]);
})->where('path', '.*');


/*
|--------------------------------------------------------------------------
| Auth Redirect (post-login)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        'client' => redirect()->route('client.dashboard'),
        default => redirect()->route('landing'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (shared)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/assign', [AdminOrderController::class, 'assign'])->name('orders.assign');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('/orders/distribute', [AdminOrderController::class, 'distribute'])->name('orders.distribute');

    // Products
    Route::resource('products', AdminProductController::class);

    // Operators
    Route::resource('operators', OperatorController::class)->except(['show']);
    Route::patch('/operators/{operator}/toggle', [OperatorController::class, 'toggleActive'])->name('operators.toggle');

    // Invoices
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');

    // Chat
    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [AdminChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/start/{user}', [AdminChatController::class, 'start'])->name('chat.start');
});

/*
|--------------------------------------------------------------------------
| Operator Routes
|--------------------------------------------------------------------------
*/

Route::prefix('operator')->name('operator.')->middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/', [OperatorDashboard::class, 'index'])->name('dashboard');

    // Orders (assigned to this operator)
    Route::get('/orders', [OperatorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OperatorOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OperatorOrderController::class, 'updateStatus'])->name('orders.status');

    // Chat
    Route::get('/chat', [OperatorChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}', [OperatorChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [OperatorChatController::class, 'send'])->name('chat.send');
});

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/', [ClientDashboard::class, 'index'])->name('dashboard');
    Route::get('/orders', [ClientOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [ClientOrderController::class, 'show'])->name('orders.show');
});

require __DIR__.'/auth.php';
