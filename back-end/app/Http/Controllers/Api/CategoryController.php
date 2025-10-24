<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Repositories\CategoryRepositoryInterface;
use App\Traits\ApiResponser;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;


/**
 * @OA\PathItem()
 * @OA\Tag(name="Categories", description="Category management endpoints")
 */
class CategoryController extends Controller
{
    protected $categories;
    use ApiResponser;

    public function __construct(CategoryRepositoryInterface $categories, Request $request)
    {
        $this->categories = $categories;
    }

    /**
     * @OA\Get(
     *   path="/api/categories",
     *   tags={"Categories"},
     *   summary="Get list of categories",
     *   @OA\Response(response=200, description="Successful retrieval of categories")
     * )
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        return $this->categories->paginate($perPage);
    }

    /**
     * @OA\Get(
     *   path="/api/public/categories",
     *   tags={"Public Categories"},
     *   summary="Get list of categories for public website",
     *   @OA\Response(response=200, description="Successful retrieval of categories")
     * )
     */
    public function publicIndex()
    {
        $categories = Category::all();
        return $this->success($categories, 'Categories retrieved successfully.');
    }

    /**
     * @OA\Post(
     *   path="/api/categories",
     *   tags={"Categories"},
     *   summary="Create a new category",
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"name","slug"},
     *       @OA\Property(property="name", type="string"),
     *       @OA\Property(property="slug", type="string")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Category created successfully"),
     *   @OA\Response(response=400, description="Bad request")
     * )
     */
    public function store(CategoryRequest $request)
    {
        $this->authorize('create', Category::class); 

        $category = $this->categories->create($request->validated());
        return $this->success($category, 'Category created successfully.', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *   path="/api/categories/{id}",
     *   tags={"Categories"},
     *   summary="Get a specific category",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="Successful retrieval of category"),
     *   @OA\Response(response=404, description="Category not found")
     * )
     */
    public function show($id)
    {
        $category = $this->categories->find($id);
        if (! $category) {
            return response()->json(['message' => 'Category not found'], Response::HTTP_NOT_FOUND);
        }
        return response()->json($category, Response::HTTP_OK);
    }

    /**
     * @OA\Put(
     *   path="/api/categories/{id}",
     *   tags={"Categories"},
     *   summary="Update a specific category",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       @OA\Property(property="name", type="string"),
     *       @OA\Property(property="slug", type="string")
     *     )
     *   ),
     *   @OA\Response(response=200, description="Category updated successfully"),
     *   @OA\Response(response=404, description="Category not found")
     * )
     */
    public function update(CategoryRequest $request, $id)
    {
        $category = $this->categories->find($id);
        if (! $category) {
            return response()->json(['message' => 'Category not found'], Response::HTTP_NOT_FOUND);
        }

        $this->categories->update($category, $request->validated());
        return response()->json($category->fresh(), Response::HTTP_OK);
    }

    /**
     * @OA\Delete(
     *   path="/api/categories/{id}",
     *   tags={"Categories"},
     *   summary="Delete a specific category",
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=204, description="Category deleted successfully"),
     *   @OA\Response(response=404, description="Category not found")
     * )
     */
    public function destroy($id)
    {
        $category = $this->categories->find($id);
        if (! $category) {
            return response()->json(['message' => 'Category not found'], Response::HTTP_NOT_FOUND);
        }

        $this->categories->delete($category);
        return response()->noContent();
    }
}
