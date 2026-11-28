<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_members(): void
    {
        $member = Member::factory()->create(['name' => 'Nama Penguji']);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Nama Penguji')
            ->assertDontSee('text-lowercase', false)
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertSee('Hapus anggota?')
            ->assertSee('Ya, hapus')
            ->assertDontSee('onsubmit="return confirm(', false)
            ->assertSee('ratio ratio-1x1')
            ->assertSee('btn btn-light w-100 h-100 rounded-0 text-success', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee(route('members.update', $member), false);
    }

    public function test_member_can_be_added(): void
    {
        $response = $this->post(route('members.store'), [
            'name' => 'Budi Santoso',
            'role' => 'Backend',
            'description' => 'Mengerjakan basis data dan API.',
            'skills' => 'Laravel, PHP',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('members', [
            'name' => 'Budi Santoso',
            'role' => 'Backend',
        ]);
    }

    public function test_member_can_be_added_with_a_photo(): void
    {
        Storage::fake('public');

        $response = $this->post(route('members.store'), [
            'name' => 'Budi Santoso',
            'role' => 'Backend',
            'photo' => $this->fakePng('budi.png'),
        ]);

        $response->assertRedirect(route('home'));
        $member = Member::query()->where('name', 'Budi Santoso')->firstOrFail();

        $this->assertNotNull($member->photo_path);
        Storage::disk('public')->assertExists($member->photo_path);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($member->photo_path), false);
    }

    public function test_member_cannot_be_added_with_a_non_image_file(): void
    {
        Storage::fake('public');

        $response = $this->from(route('home'))->post(route('members.store'), [
            'name' => 'Budi Santoso',
            'role' => 'Backend',
            'photo' => UploadedFile::fake()->create('document.pdf', 20, 'application/pdf'),
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('members', ['name' => 'Budi Santoso']);
        $this->assertSame([], Storage::disk('public')->allFiles('members'));
    }

    public function test_member_can_be_updated(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('members/current-photo.jpg', 'current photo');
        $member = Member::factory()->create([
            'name' => 'Nama Lama',
            'role' => 'Developer',
            'photo_path' => 'members/current-photo.jpg',
        ]);

        $response = $this->put(route('members.update', $member), [
            'name' => 'Nama Baru',
            'role' => 'Ketua Tim',
            'description' => 'Deskripsi diperbarui.',
            'skills' => 'Laravel, PHP',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'name' => 'Nama Baru',
            'role' => 'Ketua Tim',
            'description' => 'Deskripsi diperbarui.',
            'photo_path' => 'members/current-photo.jpg',
        ]);
        Storage::disk('public')->assertExists('members/current-photo.jpg');
    }

    public function test_member_photo_can_be_replaced_during_update(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('members/old-photo.jpg', 'old photo');
        $member = Member::factory()->create(['photo_path' => 'members/old-photo.jpg']);

        $response = $this->put(route('members.update', $member), [
            'name' => $member->name,
            'role' => $member->role,
            'photo' => $this->fakePng('new-photo.png'),
        ]);

        $response->assertRedirect(route('home'));
        $member->refresh();

        $this->assertNotSame('members/old-photo.jpg', $member->photo_path);
        Storage::disk('public')->assertExists($member->photo_path);
        Storage::disk('public')->assertMissing('members/old-photo.jpg');
    }

    public function test_invalid_member_update_returns_to_its_edit_modal(): void
    {
        $member = Member::factory()->create(['name' => 'Nama Lama']);

        $response = $this->put(route('members.update', $member), [
            'name' => '',
            'role' => 'Developer',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrors('name')
            ->assertSessionHas('edit_member_id', $member->id);

        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'name' => 'Nama Lama',
        ]);
    }

    public function test_member_requires_name_and_role(): void
    {
        $response = $this->from(route('home'))->post(route('members.store'), []);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrors(['name', 'role']);
    }

    public function test_member_can_be_deleted(): void
    {
        $member = Member::factory()->create();

        $response = $this->delete(route('members.destroy', $member));

        $response->assertRedirect(route('home'));
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_deleting_a_member_also_deletes_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('members/to-delete.jpg', 'photo');
        $member = Member::factory()->create(['photo_path' => 'members/to-delete.jpg']);

        $response = $this->delete(route('members.destroy', $member));

        $response->assertRedirect(route('home'));
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
        Storage::disk('public')->assertMissing('members/to-delete.jpg');
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII='),
        );
    }
}
