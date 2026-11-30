<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_read_data_without_management_controls(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        foreach (['siswa.index', 'obat.index', 'kunjungan.index'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Mode user: hanya baca');
        }

        $this->get(route('siswa.index'))->assertDontSee('Tambah Siswa')->assertDontSee('Hapus');
    }

    public function test_user_cannot_create_update_or_delete_student_data(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $siswa = Siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10A',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '08123456789',
        ]);

        $this->actingAs($user)
            ->get(route('siswa.create'))
            ->assertForbidden();

        $this->post(route('siswa.store'), [])->assertForbidden();
        $this->put(route('siswa.update', $siswa), [])->assertForbidden();
        $this->delete(route('siswa.destroy', $siswa))->assertForbidden();

        $this->assertDatabaseHas('siswas', ['id' => $siswa->id]);
    }

    public function test_admin_can_access_management_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('siswa.create'))
            ->assertOk();
    }
}