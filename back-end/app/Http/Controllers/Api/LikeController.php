<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\ApiResponser;

/**
 * @OA\PathItem()
 * @OA\Tag(name="Likes", description="Like management endpoints")
 */
class LikeController extends Controller
{
    use ApiResponser;

    /**
     * @OA\Post(
     *   path="/api/public/posts/{postId}/like",
     *   tags={"Public Likes"},
     *   summary="Like a post",
     *   @OA\Parameter(
     *     name="postId",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Post liked successfully"),
     *   @OA\Response(response=400, description="Already liked")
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

        $ipAddress = $request->ip();

        // Check if already liked from this IP
        $existingLike = Like::where('post_id', $postId)
                           ->where('ip_address', $ipAddress)
                           ->first();

        if ($existingLike) {
            return $this->error('You have already liked this post', Response::HTTP_BAD_REQUEST);
        }

        $like = Like::create([
            'post_id' => $postId,
            'ip_address' => $ipAddress,
        ]);

        // Update like count
        $post->increment('likes');

        return $this->success($like, 'Post liked successfully.', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *   path="/api/public/posts/{postId}/likes",
     *   tags={"Public Likes"},
     *   summary="Get like count for a post",
     *   @OA\Parameter(
     *     name="postId",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Like count retrieved successfully")
     * )
     */
    public function show($postId)
    {
        $post = Post::where('id', $postId)
                   ->where('status', 'published')
                   ->first();
        
        if (!$post) {
            return $this->error('Post not found', Response::HTTP_NOT_FOUND);
        }

        $likeCount = Like::where('post_id', $postId)->count();

        return $this->success(['likes' => $likeCount], 'Like count retrieved successfully.');
    }
}