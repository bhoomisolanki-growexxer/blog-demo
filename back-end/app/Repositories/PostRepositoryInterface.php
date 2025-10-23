<?php

namespace App\Repositories;

/**
 * Interface for PostRepository
 */
interface PostRepositoryInterface
{
    public function paginate(int $perPage);
    
    public function create(array $data);
    
    public function find($id);
    
    public function update($post, array $data);
    
    public function delete($post);
}