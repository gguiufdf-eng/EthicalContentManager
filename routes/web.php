use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);
Route::post('/add-page', [DashboardController::class, 'addPage']);
Route::post('/publish-post', [DashboardController::class, 'publishPost']);
Route::post('/reply-comments', [DashboardController::class, 'replyComments']);
