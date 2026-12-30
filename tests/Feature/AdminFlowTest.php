<?php

namespace Tests\Feature;

use App\Models\Catatan;
use App\Models\Kategori;
use App\Models\Users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_all_admin_pages(): void
    {
        $admin = Users::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/manageusers')->assertStatus(200);
        $this->actingAs($admin)->get('/managekategori')->assertStatus(200);
        $this->actingAs($admin)->get('/managetugas')->assertStatus(200);
    }

    public function test_admin_can_crud_users_and_cannot_delete_or_demote_self(): void
    {
        $admin = Users::factory()->admin()->create();

        // Create user
        $this->actingAs($admin)->postJson('/tambah-user', [
            'namaUser' => 'Mahasiswa Uji',
            'nis' => '434228888',
            'alamat' => 'Jl. Pengujian No. 88',
            'email' => 'uji@example.com',
            'password' => 'password123',
        ])->assertStatus(201);

        $created = Users::where('EMAIL', 'uji@example.com')->firstOrFail();

        // Edit user
        $this->actingAs($admin)->putJson('/edit-user/' . $created->id, [
            'edit_namaUser' => 'Mahasiswa Uji Updated',
            'edit_nis' => '434228888',
            'edit_alamat' => 'Jl. Pengujian Baru No. 99',
            'edit_email' => 'uji@example.com',
            'edit_role' => 0,
        ])->assertStatus(200);

        $this->assertEquals('Mahasiswa Uji Updated', $created->fresh()->NAMA);

        // Admin cannot demote self
        $this->actingAs($admin)->putJson('/edit-user/' . $admin->id, [
            'edit_namaUser' => $admin->NAMA,
            'edit_nis' => $admin->NIS,
            'edit_alamat' => $admin->ALAMAT,
            'edit_email' => $admin->EMAIL,
            'edit_role' => 0,
        ])->assertStatus(422);

        // Admin cannot delete self
        $this->actingAs($admin)->deleteJson('/delete-user/' . $admin->id)->assertStatus(422);

        // Admin can delete other user
        $this->actingAs($admin)->deleteJson('/delete-user/' . $created->id)->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_can_crud_kategori_and_cannot_delete_used_kategori(): void
    {
        $admin = Users::factory()->admin()->create();
        $student = Users::factory()->create();

        // Create kategori
        $this->actingAs($admin)->postJson('/tambah-kategori', [
            'namaKategori' => 'Kategori Sementara',
        ])->assertStatus(201);

        $kategori = Kategori::where('Nama_Kategori', 'Kategori Sementara')->firstOrFail();

        // Edit kategori
        $this->actingAs($admin)->putJson('/edit-kategori/' . $kategori->id, [
            'edit_namaKategori' => 'Kategori Diedit',
        ])->assertStatus(200);
        $this->assertEquals('Kategori Diedit', $kategori->fresh()->Nama_Kategori);

        // Attach a catatan to this kategori -> deletion must be blocked cleanly (422)
        $catatan = Catatan::create([
            'users_id' => $student->id,
            'kategori_id' => $kategori->id,
            'HARI' => '2026-12-30',
            'KEGIATAN' => 'Dipakai oleh catatan',
        ]);

        $this->actingAs($admin)->deleteJson('/delete-kategori/' . $kategori->id)->assertStatus(422);

        // Once catatan is removed, kategori can be deleted
        $catatan->delete();
        $this->actingAs($admin)->deleteJson('/delete-kategori/' . $kategori->id)->assertStatus(200);
        $this->assertDatabaseMissing('kategori', ['id' => $kategori->id]);
    }
}
