<?php

namespace Tests\Feature;

use App\Models\Users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/register/view')->assertStatus(200);
    }

    public function test_public_log_viewer_is_not_accessible(): void
    {
        $response = $this->get('/log-viewers');
        $response->assertStatus(404);
        $response->assertSee('Halaman tidak ditemukan');
    }

    public function test_user_can_register_login_and_logout_via_post(): void
    {
        $registerResponse = $this->post('/register/data', [
            'NAMA' => 'Siswa Baru',
            'NIS' => '434229999',
            'ALAMAT' => 'Jl. Kampus No. 12, Surabaya',
            'EMAIL' => 'siswa.baru@example.com',
            'PASSWORD' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('index'));
        $this->assertDatabaseHas('users', [
            'EMAIL' => 'siswa.baru@example.com',
            'Role' => 0,
        ]);

        $loginResponse = $this->post('/submitLogin', [
            'EMAIL' => 'siswa.baru@example.com',
            'PASSWORD' => 'secret123',
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticated();

        // GET logout must not be allowed (CSRF protection)
        $this->get('/logout')->assertStatus(405);

        // POST logout succeeds
        $this->post('/logout')->assertRedirect(route('index'));
        $this->assertGuest();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = Users::factory()->admin()->create([
            'EMAIL' => 'admin.test@example.com',
            'PASSWORD' => Hash::make('adminpass123'),
        ]);

        $response = $this->post('/submitLogin', [
            'EMAIL' => $admin->EMAIL,
            'PASSWORD' => 'adminpass123',
        ]);

        $response->assertRedirect(route('adminPage'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_password_is_not_flashed_to_session_on_validation_failure(): void
    {
        $response = $this->from('/')->post('/submitLogin', [
            'EMAIL' => 'not-an-email',
            'PASSWORD' => 'MySecretPlaintextPassword',
        ]);

        $response->assertSessionHasErrors('EMAIL');
        $this->assertNull(session('_old_input.PASSWORD'));
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = Users::create([
            'NAMA' => 'Test Mass',
            'NIS' => '434220001',
            'ALAMAT' => 'Jl. Pengujian No. 1',
            'EMAIL' => 'mass@example.com',
            'PASSWORD' => Hash::make('password123'),
            'Role' => 1,
        ]);

        $this->assertEquals(0, (int) $user->fresh()->Role);
    }

    public function test_guest_is_blocked_from_all_protected_and_admin_routes(): void
    {
        $this->get('/home')->assertRedirect(route('index'));
        $this->get('/search')->assertRedirect(route('index'));
        $this->get('/notifikasi')->assertRedirect(route('index'));
        $this->post('/storeCatatan', [])->assertRedirect(route('index'));
        $this->post('/storeTugas', [])->assertRedirect(route('index'));

        $this->get('/admin')->assertRedirect(route('index'));
        $this->get('/manageusers')->assertRedirect(route('index'));
        $this->get('/managekategori')->assertRedirect(route('index'));
        $this->get('/managetugas')->assertRedirect(route('index'));
        $this->postJson('/tambah-user', [])->assertStatus(401);
        $this->putJson('/edit-user/1', [])->assertStatus(401);
        $this->deleteJson('/delete-user/1')->assertStatus(401);
        $this->postJson('/tambah-kategori', [])->assertStatus(401);
    }

    public function test_regular_user_cannot_access_admin_panel_or_escalate_privilege(): void
    {
        $student = Users::factory()->create();

        $this->actingAs($student)->get('/admin')->assertStatus(403);
        $this->actingAs($student)->get('/manageusers')->assertStatus(403);
        $this->actingAs($student)->get('/managekategori')->assertStatus(403);
        $this->actingAs($student)->get('/managetugas')->assertStatus(403);

        $this->actingAs($student)
            ->putJson('/edit-user/' . $student->id, [
                'edit_namaUser' => $student->NAMA,
                'edit_nis' => $student->NIS,
                'edit_alamat' => $student->ALAMAT,
                'edit_email' => $student->EMAIL,
                'edit_role' => 1,
            ])
            ->assertStatus(403);

        $this->assertEquals(0, (int) $student->fresh()->Role);
    }
}
