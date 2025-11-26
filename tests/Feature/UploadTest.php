<?php

namespace Tests\Feature;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_requires_authentication()
    {
        $response = $this->get('/uploads');
        $response->assertRedirect('/login');
    }

    public function test_user_can_create_upload()
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $file = UploadedFile::fake()->create('file.pdf', 100);

        $response = $this->actingAs($user)->post('/uploads', [
            'title' => 'My File',
            'description' => 'Test file',
            'file' => $file,
        ]);

        $response->assertRedirect('/uploads');

        $this->assertDatabaseHas('uploads', ['title' => 'My File', 'user_id' => $user->id, 'filename' => 'file.pdf']);

        $upload = Upload::where('title', 'My File')->first();
        $this->assertNotNull($upload);
        Storage::disk(name: 'public')->assertExists($upload->filepath);
    }

    public function test_only_owner_or_admin_can_update_or_delete()
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $upload = Upload::factory()->create(['user_id' => $owner->id]);

        
        $response = $this->actingAs($other)->get(route('uploads.edit', $upload));
        $response->assertForbidden();

        
        $response = $this->actingAs($owner)->get(route('uploads.edit', $upload));
        $response->assertOk();

        
        $response = $this->actingAs($admin)->get(route('uploads.edit', $upload));
        $response->assertOk();
    }
}
