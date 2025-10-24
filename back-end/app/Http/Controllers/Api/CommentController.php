<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\ApiResponser;

/**
 * @OA\PathItem()
 * @OA\Tag(name="Comments", description="Comment management endpoints")
 */
class CommentController extends Controller
{
    use ApiResponser;

    /**
     * @OA\Get(
     *   path="/api/public/posts/{postId}/comments",
     *   tags={"Public Comments"},
     *   summary="Get comments for a post",
     *   @OA\Parameter(
     *     name="postId",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Comments retrieved successfully")
     * )
     */
    public function index($postId)
    {
        $post = Post::where('id', $postId)
                   ->where('status', 'published')
                   ->first();
        
        if (!$post) {
            return $this->error('Post not found', Response::HTTP_NOT_FOUND);
        }

        $comments = Comment::where('post_id', $postId)
                          ->where('is_approved', true)
                          ->orderBy('created_at', 'desc')
                          ->get();

        return $this->success($comments, 'Comments retrieved successfully.');
    }

    /**
     * @OA\Post(
     *   path="/api/public/posts/{postId}/comments",
     *   tags={"Public Comments"},
     *   summary="Create a new comment",
     *   @OA\Parameter(
     *     name="postId",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"content","author_name","author_email"},
     *       @OA\Property(property="content", type="string"),
     *       @OA\Property(property="author_name", type="string"),
     *       @OA\Property(property="author_email", type="string", format="email")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Comment created successfully"),
     *   @OA\Response(response=400, description="Bad request")
     * )
     */
    public function store(Request $request, $postId)
    {
        $post = Post::where('id', $postId)
                   ->where('status', 'published')
                   ->first();
        
        if (!$post) {
            return $this->error('Post not found', Response::HTTP_NOT_FOUND);
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
        ]);

        $comment = Comment::create([
            'content' => $request->content,
            'author_name' => $request->author_name,
            'author_email' => $request->author_email,
            'post_id' => $postId,
            'is_approved' => false, // Comments need admin approval
        ]);

        // Update comment count
        $post->increment('comments_count');

        return $this->success($comment, 'Comment submitted successfully. It will be reviewed before publishing.', Response::HTTP_CREATED);
    }
}