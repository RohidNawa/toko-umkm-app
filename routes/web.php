<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\CourierController as AdminCourierController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Admin\PlatformSettingController as AdminPlatformSettingController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ShippingRateController as AdminShippingRateController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\ComplaintController as CustomerComplaintController;
use App\Http\Controllers\Customer\ManualPaymentController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\StoreOnboardingController;
use App\Http\Controllers\Customer\UserAddressController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductPublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\Seller\CourierController as SellerCourierController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\InteractionController as SellerInteractionController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\OrderDocumentController as SellerOrderDocumentController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ProductPromoController as SellerProductPromoController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\ShipmentController as SellerShipmentController;
use App\Http\Controllers\Seller\StockController as SellerStockController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\Seller\ProductVariantController as SellerProductVariantController;
use App\Http\Controllers\Seller\WithdrawalController as SellerWithdrawalController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Catalog Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/etalase', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/toko/{store:slug}', [CatalogController::class, 'showStore'])->name('catalog.store');
Route::get('/produk/{slug}', [ProductPublicController::class, 'show'])->name('products.public.show');
Route::post('/webhooks/midtrans', [WebhookController::class, 'handleMidtrans'])->name('webhooks.midtrans');

/*
|--------------------------------------------------------------------------
| Authenticated Shared Routes (Semua Role Terautentikasi)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => view('dashboard'),
        };
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    Route::get('/orders/{order}/invoice/download', [InvoiceController::class, 'download'])->name('orders.invoice.download');
    Route::get('/reports/{type}/export', [ReportExportController::class, 'export'])
        ->middleware('role:seller,admin')
        ->name('reports.export');
});

/*
|--------------------------------------------------------------------------
| Customer Routes (Pembeli Umum)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:customer,seller'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::resource('addresses', UserAddressController::class)->except(['show']);
        Route::patch('addresses/{address}/default', [UserAddressController::class, 'setDefault'])->name('addresses.default');

        Route::get('store-onboarding', [StoreOnboardingController::class, 'create'])->name('store-onboarding.create');
        Route::post('store-onboarding', [StoreOnboardingController::class, 'store'])->name('store-onboarding.store');
        Route::get('store-onboarding/status', [StoreOnboardingController::class, 'status'])->name('store-onboarding.status');

        Route::get('cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('cart/items', [CartController::class, 'store'])->name('cart.items.store');
        Route::patch('cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.items.update');
        Route::patch('cart/items/{cartItem}/toggle', [CartController::class, 'toggleSelect'])->name('cart.items.toggle');
        Route::delete('cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.items.destroy');

        Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('payments/{code}', [PaymentController::class, 'show'])->name('payments.show');
        Route::get('payments/{code}/manual', [ManualPaymentController::class, 'create'])->name('payments.manual.create');
        Route::post('payments/{code}/manual', [ManualPaymentController::class, 'store'])->name('payments.manual.store');

        Route::get('orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:order_number}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('orders/{order}/complete', [CustomerOrderController::class, 'complete'])->name('orders.complete');

        Route::get('complaints', [CustomerComplaintController::class, 'index'])->name('complaints.index');
        Route::get('orders/{order}/complaints/create', [CustomerComplaintController::class, 'create'])->name('complaints.create');
        Route::post('orders/{order}/complaints', [CustomerComplaintController::class, 'store'])->name('complaints.store');
        Route::get('complaints/{complaint}', [CustomerComplaintController::class, 'show'])->name('complaints.show');

        Route::get('orders/{order}/reviews/create', [CustomerReviewController::class, 'create'])->name('reviews.create');
        Route::post('orders/{order}/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
    });

/*
|--------------------------------------------------------------------------
| Seller Routes (Pemilik Toko UMKM)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

        Route::get('store/settings', [SellerStoreController::class, 'settings'])->name('store.settings');
        Route::put('store/profile', [SellerStoreController::class, 'updateProfile'])->name('store.profile.update');
        Route::patch('store/toggle-open', [SellerStoreController::class, 'toggleOpen'])->name('store.toggle-open');
        Route::put('store/bank', [SellerStoreController::class, 'updateBank'])->name('store.bank.update');

        Route::get('couriers', [SellerCourierController::class, 'index'])->name('couriers.index');
        Route::put('couriers', [SellerCourierController::class, 'update'])->name('couriers.update');

        Route::resource('products', SellerProductController::class);
        Route::resource('products.variants', SellerProductVariantController::class)->shallow()->except(['show']);

        Route::get('products/{product}/promo', [SellerProductPromoController::class, 'edit'])->name('products.promo.edit');
        Route::put('products/{product}/promo', [SellerProductPromoController::class, 'update'])->name('products.promo.update');
        Route::delete('products/{product}/promo', [SellerProductPromoController::class, 'destroy'])->name('products.promo.destroy');

        Route::get('stocks', [SellerStockController::class, 'index'])->name('stocks.index');
        Route::post('stocks/{variant}/restock', [SellerStockController::class, 'restock'])->name('stocks.restock');
        Route::post('stocks/{variant}/adjust', [SellerStockController::class, 'adjust'])->name('stocks.adjust');
        Route::get('stocks/{variant}/movements', [SellerStockController::class, 'movements'])->name('stocks.movements');

        Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/process', [SellerOrderController::class, 'process'])->name('orders.process');
        Route::post('orders/{order}/reject', [SellerOrderController::class, 'reject'])->name('orders.reject');
        Route::get('orders/{order}/print', [SellerOrderDocumentController::class, 'print'])->name('orders.print');
        Route::post('orders/{order}/ship', [SellerShipmentController::class, 'ship'])->name('orders.ship');

        Route::get('reviews', [SellerInteractionController::class, 'reviews'])->name('reviews.index');
        Route::post('reviews/{review}/reply', [SellerInteractionController::class, 'replyReview'])->name('reviews.reply');
        Route::get('complaints', [SellerInteractionController::class, 'complaints'])->name('complaints.index');
        Route::get('complaints/{complaint}', [SellerInteractionController::class, 'showComplaint'])->name('complaints.show');
        Route::post('complaints/{complaint}/respond', [SellerInteractionController::class, 'respondComplaint'])->name('complaints.respond');

        Route::resource('withdrawals', SellerWithdrawalController::class)->only(['index', 'create', 'store']);

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('sales', [SellerReportController::class, 'sales'])->name('sales');
            Route::get('transactions', [SellerReportController::class, 'transactions'])->name('transactions');
            Route::get('top-products', [SellerReportController::class, 'topProducts'])->name('top-products');
            Route::get('categories', [SellerReportController::class, 'categories'])->name('categories');
            Route::get('inventory', [SellerReportController::class, 'inventory'])->name('inventory');
            Route::get('stock-movements', [SellerReportController::class, 'stockMovements'])->name('stock-movements');
            Route::get('balance', [SellerReportController::class, 'balance'])->name('balance');
            Route::get('cancellations', [SellerReportController::class, 'cancellations'])->name('cancellations');
        });
    });

/*
|--------------------------------------------------------------------------
| Admin Routes (Administrator Platform)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('stores', [AdminStoreController::class, 'index'])->name('stores.index');
        Route::get('stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
        Route::post('stores/{store}/approve', [AdminStoreController::class, 'approve'])->name('stores.approve');
        Route::post('stores/{store}/reject', [AdminStoreController::class, 'reject'])->name('stores.reject');
        Route::post('stores/{store}/suspend', [AdminStoreController::class, 'suspend'])->name('stores.suspend');
        Route::post('stores/{store}/unsuspend', [AdminStoreController::class, 'unsuspend'])->name('stores.unsuspend');

        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

        Route::get('moderation/products', [AdminModerationController::class, 'products'])->name('moderation.products');
        Route::post('moderation/products/{product}/takedown', [AdminModerationController::class, 'takedownProduct'])->name('moderation.products.takedown');
        Route::get('moderation/reviews', [AdminModerationController::class, 'reviews'])->name('moderation.reviews');
        Route::patch('moderation/reviews/{review}/hide', [AdminModerationController::class, 'hideReview'])->name('moderation.reviews.hide');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('couriers', AdminCourierController::class)->except(['show']);
        Route::resource('shipping-rates', AdminShippingRateController::class)->except(['show']);

        Route::get('settings', [AdminPlatformSettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [AdminPlatformSettingController::class, 'update'])->name('settings.update');

        Route::get('finance/manual-payments', [AdminFinanceController::class, 'manualPayments'])->name('finance.manual-payments');
        Route::post('finance/manual-payments/{payment}/approve', [AdminFinanceController::class, 'approveManualPayment'])->name('finance.manual-payments.approve');
        Route::post('finance/manual-payments/{payment}/reject', [AdminFinanceController::class, 'rejectManualPayment'])->name('finance.manual-payments.reject');
        Route::get('finance/withdrawals', [AdminFinanceController::class, 'withdrawals'])->name('finance.withdrawals');
        Route::post('finance/withdrawals/{withdrawal}/complete', [AdminFinanceController::class, 'completeWithdrawal'])->name('finance.withdrawals.complete');
        Route::post('finance/withdrawals/{withdrawal}/reject', [AdminFinanceController::class, 'rejectWithdrawal'])->name('finance.withdrawals.reject');

        Route::get('complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::post('complaints/{complaint}/resolve', [AdminComplaintController::class, 'resolve'])->name('complaints.resolve');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('stores', [AdminReportController::class, 'stores'])->name('stores');
            Route::get('payouts', [AdminReportController::class, 'payouts'])->name('payouts');
        });
    });

require __DIR__.'/auth.php';
