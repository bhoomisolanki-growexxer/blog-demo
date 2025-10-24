<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Http\Requests\PostRequest;
use App\Repositories\PostRepositoryInterface;
use App\Traits\ApiResponser;

/**
 * @OA\PathItem()
 * @OA\Tag(name="Posts", description="Post management endpoints")
 */
class PostController extends Controller
{
    protected $postRepository;
    use ApiResponser;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    /**
     * @OA\Get(
     *   path="/api/posts",
     *   tags={"Posts"},
     *   summary="Get list of posts",
     *   @OA\Response(response=200, description="Successful retrieval of posts")
     * )
     */
    public function index()
    {
        return $this->postRepository->paginate(10);
    }

    /**
     * @OA\Get(
     *   path="/api/public/posts",
     *   tags={"Public Posts"},
     *   summary="Get list of published posts for public website",
     *   @OA\Response(response=200, description="Successful retrieval of published posts")
     * )
     */
    public function publicIndex(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $categoryId = $request->query('category_id');
        
        $query = Post::where('status', 'published')
                    ->with(['category', 'user'])
                    ->orderBy('published_at', 'desc');
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        $posts = $query->paginate($perPage);
        return $this->success($posts, 'Published posts retrieved successfully.');
    }

    /**
     * @OA\Get(
     *   path="/api/public/posts/{id}",
     *   tags={"Public Posts"},
     *   summary="Get a specific published post for public website",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     description="ID of the post to retrieve",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Successful retrieval of post"),
     *   @OA\Response(response=404, description="Post not found")
     * )
     */
    public function publicShow($id)
    {
        $post = Post::where('id', $id)
                   ->where('status', 'published')
                   ->with(['category', 'user'])
                   ->first();
        
        if (!$post) {
            return $this->error('Post not found', Response::HTTP_NOT_FOUND);
        }
        
        // Increment view count
        $post->increment('views');
        
        return $this->success($post, 'Post retrieved successfully.');
    }

    /**
     * @OA\Post(
     *   path="/api/posts",
     *   tags={"Posts"},
     *   summary="Create a new post",
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"title","content","user_id","slug","status"},
     *       @OA\Property(property="title", type="string"),
     *       @OA\Property(property="content", type="string"),
     *       @OA\Property(property="user_id", type="integer"),
     *       @OA\Property(property="slug", type="string"),
     *       @OA\Property(property="status", type="string"),
     *       @OA\Property(property="published_at", type="string", format="date-time"),
     *       @OA\Property(property="category_id", type="integer"),
     *       @OA\Property(property="featured_image", type="string"),
     *       @OA\Property(property="tags", type="string")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Post created successfully")
     * )
     */
    public function store(PostRequest $request)
    {
        $this->authorize('create', Post::class);
        $post = $this->postRepository->create($request->validated());
        return $this->success($post, 'Post created successfully.', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *   path="/api/posts/{id}",
     *   tags={"Posts"},
     *   summary="Get a specific post",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     description="ID of the post to retrieve",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Successful retrieval of post"),
     *   @OA\Response(response=404, description="Post not found")
     * )
     */
    public function show(Post $post)
    {
        return $post;
    }

    /**
     * @OA\Put(
     *   path="/api/posts/{id}",
     *   tags={"Posts"},
     *   summary="Update a specific post",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     description="ID of the post to update",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       @OA\Property(property="title", type="string"),
     *       @OA\Property(property="content", type="string"),
     *       @OA\Property(property="user_id", type="integer"),
     *       @OA\Property(property="slug", type="string"),
     *       @OA\Property(property="status", type="string"),
     *       @OA\Property(property="published_at", type="string", format="date-time"),
     *       @OA\Property(property="category_id", type="integer"),
     *       @OA\Property(property="featured_image", type="string"),
     *       @OA\Property(property="tags", type="string")
     *     )
     *   ),
     *   @OA\Response(response=200, description="Post updated successfully"),
     *   @OA\Response(response=404, description="Post not found")
     * )
     */
    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        
        $post = $this->postRepository->update($post, $request->validated());
        return $this->success($post, 'Post updated successfully.', Response::HTTP_OK);
    }

    /**
     * @OA\Delete(
     *   path="/api/posts/{id}",
     *   tags={"Posts"},
     *   summary="Delete a specific post",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     description="ID of the post to delete",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=204, description="Post deleted successfully"),
     *   @OA\Response(response=404, description="Post not found")
     * )
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        
        $this->postRepository->delete($post);
        return response()->noContent();
    }
}
