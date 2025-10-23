<?php

namespace App\Services;

use App\Repositories\CategoryRepositoryInterface;

class CategoryService
{
    protected $categoryRepository;

    /**
     * CategoryService constructor.
     *
     * @param CategoryRepositoryInterface $categoryRepository
     */
    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Get all categories with pagination.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllCategories($perPage = 10)
    {
        return $this->categoryRepository->paginate($perPage);
    }

    /**
     * Create a new category.
     *
     * @param array $data
     * @return \App\Models\Category
     */
    public function createCategory(array $data)
    {
        return $this->categoryRepository->create($data);
    }

    /**
     * Get a category by its ID.
     *
     * @param int $id
     * @return \App\Models\Category|null
     */
    public function getCategoryById($id)
    {
        return $this->categoryRepository->find($id);
    }

    /**
     * Update an existing category.
     *
     * @param int $id
     * @param array $data
     * @return \App\Models\Category|null
     */
    public function updateCategory($id, array $data)
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return null;
        }
        return $this->categoryRepository->update($category, $data);
    }

    /**
     * Delete a category by its ID.
     *
     * @param int $id
     * @return bool|null
     */
    public function deleteCategory($id)
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return null;
        }
        return $this->categoryRepository->delete($category);
    }
}