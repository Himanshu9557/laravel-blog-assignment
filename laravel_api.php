use App\Http\Controllers\Api\PostController;

Route::get('/posts', [PostController::class, 'index']); // list posts w/ comments_count
Route::get('/posts/search', [PostController::class, 'search']); // ?q=keyword
Route::get('/users/{user}/posts', [PostController::class, 'postsByUser']); // posts by user

// Protected routes - requires auth:sanctum or auth:api depending on setup
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts', [PostController::class, 'store']); // create post
});