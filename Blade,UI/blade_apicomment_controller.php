// routes/api.php
use App\Http\Controllers\Api\CommentController;
Route::middleware('auth:sanctum')->post('/comments', [CommentController::class, 'store']);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment; // Make sure to import the Comment model
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'comment' => 'required|string',
        ]);

        $user = $request->user();

        $comment = Comment::create([
            'post_id' => $request->post_id,
            'user_id' => $user->id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'id' => $comment->id,
            'comment' => $comment->comment,
            'user_name' => $user->name,
            'created_at' => $comment->created_at,
        ], 201);
    }
}