<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_tasks_index_page_loads_successfully()
    {
        $response = $this->get('/tasks');
        $response->assertStatus(200);
        $response->assertSee('Danh sách công việc'); // hoặc tiêu đề bạn dùng
    }
}
