<?php

namespace App\Services;

use App\Repositories\PostRepositoryInterface;

class PostService
{
    protected $postRepository;

    /**
     * PostService constructor.
     *
     * @param PostRepositoryInterface $postRepository
     */
    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    /**
     * Get all posts with pagination.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPosts($perPage = 10)
    {
        return $this->postRepository->paginate($perPage);
    }

    /**
     * Create a new post.
     *
     * @param array $data
     * @return \App\Models\Post
     */
    public function createPost(array $data)
    {
        return $this->postRepository->create($data);
    }

    /**
     * Get a post by its ID.
     *
     * @param int $id
     * @return \App\Models\Post|null
     */
    public function getPostById($id)
    {
        return $this->postRepository->find($id);
    }

    /**
     * Update an existing post.
     *
     * @param int $id
     * @param array $data
     * @return \App\Models\Post|null
     */
    public function updatePost($id, array $data)
    {
        $post = $this->postRepository->find($id);
        if (!$post) {
            return null;
        }
        return $this->postRepository->update($post, $data);
    }

    /**
     * Delete a post by its ID.
     *
     * @param int $id
     * @return bool|null
     */
    public function deletePost($id)
    {
        $post = $this->postRepository->find($id);
        if (!$post) {
            return null;
        }
        return $this->postRepository->delete($post);
    }
}