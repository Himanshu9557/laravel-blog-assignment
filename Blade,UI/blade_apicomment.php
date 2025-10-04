// routes/api.php
use App\Http\Controllers\Api\CommentController;

Route::middleware('auth:sanctum')->post('/comments', [CommentController::class, 'store']);

// app/Http/Controllers/Api/CommentController.php
public function store(Request $request)
{
    $request->validate([
        'post_id' => 'required|exists:posts,id',
        'comment' => 'required|string',
    ]);

    $user = $request->user();

    $comment = \App\Models\Comment::create([
        'post_id' => $request->post_id,
        'user_id' => $user->id,
        'comment' => $request->comment,
    ]);

    // return small payload used by frontend
    return response()->json([
        'id' => $comment->id,
        'comment' => $comment->comment,
        'user_name' => $user->name,
        'created_at' => $comment->created_at,
    ], 201);
}
