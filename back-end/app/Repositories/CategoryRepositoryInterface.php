<?php

namespace App\Repositories;

/**
 * Interface for CategoryRepository
 */
interface CategoryRepositoryInterface
{
    public function paginate(int $perPage);
    
    public function create(array $data);
    
    public function find($id);
    
    public function update($category, array $data);
    
    public function delete($category);
}