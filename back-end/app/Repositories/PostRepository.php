<?php

namespace App\Repositories;

use App\Models\Post;

/**
 * PostRepository handles data operations for Post model.
 */
class PostRepository implements PostRepositoryInterface
{
    protected $model;

    /**
     * PostRepository constructor.
     *
     * @param Post $post
     */
    public function __construct(Post $post)
    {
        $this->model = $post;
    }

    /**
     * Paginate posts.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate($perPage)
    {
        return $this->model->paginate($perPage);
    }

    /**
     * Create a new post.
     *
     * @param array $data
     * @return Post
     */
    public function create(array $data)
    {
           return $this->model->create($data);
    }

    /**
     * Find a Post by ID.
     *
     * @param int $id
     * @return Post|null
     */
    public function find($id)
    {
        return $this->model->find($id);
    }

    /**
     * Update a post.
     *
     * @param Post $post
     * @param array $data
     * @return Post
     */
    public function update($post, array $data)
    {
        $post->update($data);
        return $post;
    }

    /**
     * Delete a post.
     *
     * @param Post $post
     * @return bool|null
     */
    public function delete($post)
    {
        return $post->delete();
    }
}