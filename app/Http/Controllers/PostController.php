<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
class PostController extends Controller
{
    public function index(Request $request)
    {
        $postList = Post::where(1)->get();

        return view('post.index', compact('postList'));
    }
    public function deletePost(int $id)
    {
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('home')->with('success', 'Post deleted successfully');
    }
}
