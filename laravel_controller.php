php artisan make:controller Api/PostController

// app/Http/Controllers/Api/PostController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // 1) List all posts with comments count
    public function index()
    {
        // Eager load author & comments count
        $posts = Post::with('author')
            ->withCount('comments')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($posts);
    }

    // 2) Get posts of a particular user (userId from route)
    public function postsByUser($userId)
    {
        $user = User::findOrFail($userId);
        $posts = $user->posts()->withCount('comments')->get();
        return response()->json([
            'user' => $user->only(['id','name','email']),
            'posts' => $posts,
        ]);
    }

    // 3) Search posts by keyword in title or content
    public function search(Request $request)
    {
        $q = $request->query('q', '');
        $posts = Post::where('title', 'like', "%{$q}%")
            ->orWhere('content', 'like', "%{$q}%")
            ->with('author')
            ->withCount('comments')
            ->get();

        return response()->json($posts);
    }

    // 4) Create a post (only for logged-in user)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $user = $request->user();

        $post = $user->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json($post, 201);
    }
}