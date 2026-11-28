<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Detail')
            ->assertSee('Edit')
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

    public function test_member_can_be_updated(): void
    {
        $member = Member::factory()->create([
            'name' => 'Nama Lama',
            'role' => 'Developer',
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
        ]);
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
}
