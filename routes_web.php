use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlockController;
use App\Http\Controllers\FeedRecordController;
use App\Http\Controllers\EggProductionController;
// ... other controllers

// Basic Laravel Auth Setup (using Breeze or Jetstream)
// php artisan breeze:install or php artisan jetstream:install
require __DIR__.'/auth.php'; 

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard (Home)
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // CRUD Resources
    Route::resource('flocks', FlockController::class);
    Route::resource('feeds', FeedRecordController::class)->names('feeding');
    Route::resource('production', EggProductionController::class)->names('eggs');
    Route::resource('health', HealthRecordController::class)->names('health');
    Route::resource('finance', FinancialTransactionController::class)->names('finance');
    Route::resource('sales', SaleController::class);
});