<?php

namespace App\Repositories;

use App\Models\Category;

/**
 * CategoryRepository handles data operations for Category model.
 */
class CategoryRepository implements CategoryRepositoryInterface
{
    protected $model;

    /**
     * CategoryRepository constructor.
     *
     * @param Category $category
     */
    public function __construct(Category $category)
    {
        $this->model = $category;
    }

    /**
     * Paginate categories.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate($perPage)
    {
        return $this->model->paginate($perPage);
    }

    /**
     * Create a new category.
     *
     * @param array $data
     * @return Category
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Find a category by ID.
     *
     * @param int $id
     * @return Category|null
     */
    public function find($id)
    {
        return $this->model->find($id);
    }

    /**
     * Update a category.
     *
     * @param Category $category
     * @param array $data
     * @return Category
     */
    public function update($category, array $data)
    {
        $category->update($data);
        return $category;
    }

    /**
     * Delete a category.
     *
     * @param Category $category
     * @return bool|null
     */
    public function delete($category)
    {
        return $category->delete();
    }
}