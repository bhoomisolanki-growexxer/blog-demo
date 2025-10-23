<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Post;
use App\Repositories\PostRepository;

class PostTest extends TestCase
{
    protected $postRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->postRepository = new PostRepository();
    }

    public function testCanCreatePost()
    {
        $postData = [
            'title' => 'Test Post',
            'slug' => 'test-post',
            'content' => 'Test content',
            'category_id' => 1
        ];
        
        $post = $this->postRepository->create($postData);
        
        $this->assertInstanceOf(Post::class, $post);
        $this->assertEquals($postData['title'], $post->title);
        $this->assertEquals($postData['slug'], $post->slug);
        $this->assertEquals($postData['content'], $post->content);
    }

    public function testCanRetrievePost()
    {
        $post = $this->postRepository->create([
            'title' => 'Test Post',
            'slug' => 'test-post',
            'content' => 'Test content',
            'category_id' => 1
        ]);
        
        $foundPost = $this->postRepository->find($post->id);
        
        $this->assertNotNull($foundPost);
        $this->assertEquals($post->id, $foundPost->id);
    }

    public function testCanUpdatePost()
    {
        $post = $this->postRepository->create([
            'title' => 'Test Post',
            'slug' => 'test-post',
            'content' => 'Test content',
            'category_id' => 1
        ]);
        
        $updatedData = [
            'title' => 'Updated Post',
            'slug' => 'updated-post',
            'content' => 'Updated content',
            'category_id' => 2
        ];
        
        $this->postRepository->update($post, $updatedData);
        
        $this->assertEquals('Updated Post', $post->fresh()->title);
        $this->assertEquals('updated-post', $post->fresh()->slug);
        $this->assertEquals('Updated content', $post->fresh()->content);
    }

    public function testCanDeletePost()
    {
        $post = $this->postRepository->create([
            'title' => 'Test Post',
            'slug' => 'test-post',
            'content' => 'Test content',
            'category_id' => 1
        ]);
        
        $this->postRepository->delete($post);
        
        $this->assertNull($this->postRepository->find($post->id));
    }
}