<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Category;
use App\Repositories\CategoryRepository;

class CategoryTest extends TestCase
{
    protected $categoryRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categoryRepository = new CategoryRepository();
    }

    public function testCanCreateCategory()
    {
        $categoryData = ['name' => 'Test Category', 'slug' => 'test-category'];
        $category = $this->categoryRepository->create($categoryData);
        
        $this->assertInstanceOf(Category::class, $category);
        $this->assertEquals($categoryData['name'], $category->name);
        $this->assertEquals($categoryData['slug'], $category->slug);
    }

    public function testCanRetrieveCategory()
    {
        $category = $this->categoryRepository->create(['name' => 'Test Category', 'slug' => 'test-category']);
        $foundCategory = $this->categoryRepository->find($category->id);
        
        $this->assertNotNull($foundCategory);
        $this->assertEquals($category->id, $foundCategory->id);
    }

    public function testCanUpdateCategory()
    {
        $category = $this->categoryRepository->create(['name' => 'Test Category', 'slug' => 'test-category']);
        $updatedData = ['name' => 'Updated Category', 'slug' => 'updated-category'];
        $this->categoryRepository->update($category, $updatedData);
        
        $this->assertEquals('Updated Category', $category->fresh()->name);
        $this->assertEquals('updated-category', $category->fresh()->slug);
    }

    public function testCanDeleteCategory()
    {
        $category = $this->categoryRepository->create(['name' => 'Test Category', 'slug' => 'test-category']);
        $this->categoryRepository->delete($category);
        
        $this->assertNull($this->categoryRepository->find($category->id));
    }
}