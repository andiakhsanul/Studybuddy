<?php

namespace Tests\Feature;

use App\Models\Catatan;
use App\Models\Kategori;
use App\Models\Pengingat;
use App\Models\Tugas;
use App\Models\Users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatatanAndTugasFlowTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $kategoriA;
    private Kategori $kategoriB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kategoriA = Kategori::create(['Nama_Kategori' => 'Akademik']);
        $this->kategoriB = Kategori::create(['Nama_Kategori' => 'Praktikum']);
    }

    public function test_user_can_perform_full_crud_on_own_catatan_and_tugas(): void
    {
        $user = Users::factory()->create();

        // Dashboard loads cleanly (including with filter query param)
        $this->actingAs($user)->get('/home')->assertStatus(200);
        $this->actingAs($user)->get('/home?kategoriFilter=' . $this->kategoriA->id)->assertStatus(200);

        // Create catatan
        $this->actingAs($user)->post('/storeCatatan', [
            'hari' => '2026-12-30',
            'kegiatan' => 'Belajar Keamanan Web Laravel yang Mendalam',
            'kategori' => $this->kategoriA->id,
        ])->assertRedirect(route('home'));

        $catatan = Catatan::where('users_id', $user->id)->firstOrFail();
        $this->assertEquals('Belajar Keamanan Web Laravel yang Mendalam', $catatan->KEGIATAN);

        // Update catatan
        $this->actingAs($user)->put('/updateCatatan/' . $catatan->id, [
            'hari' => '2026-12-31',
            'kegiatan' => 'Review Audit StudyBuddy',
            'kategori' => $this->kategoriB->id,
        ])->assertRedirect(route('home'));

        $this->assertEquals('Review Audit StudyBuddy', $catatan->fresh()->KEGIATAN);

        // Update kategori via AJAX
        $this->actingAs($user)->putJson('/catatan/' . $catatan->id . '/update-kategori', [
            'kategori_id' => $this->kategoriA->id,
        ])->assertStatus(200);
        $this->assertEquals($this->kategoriA->id, $catatan->fresh()->kategori_id);

        // Create tugas under own catatan
        $this->actingAs($user)->postJson('/storeTugas', [
            'DESK_TUGAS' => 'Menulis Feature Test Lengkap untuk Anti-IDOR dan Autentikasi',
            'TENGGAT_WAKTU' => '2026-12-31 18:00:00',
            'STATUS' => 0,
            'Skala_Prioritas' => 1,
            'jadwalharian_id' => $catatan->id,
        ])->assertStatus(201);

        $tugas = Tugas::where('jadwalharian_id', $catatan->id)->firstOrFail();
        $this->assertEquals($user->id, $tugas->users_id);

        // Update tugas
        $this->actingAs($user)->putJson('/tugas/' . $tugas->id, [
            'DESK_TUGAS' => 'Feature Test Selesai',
            'TENGGAT_WAKTU' => '2026-12-31 20:00:00',
            'STATUS' => 1,
            'Skala_Prioritas' => 0,
        ])->assertStatus(200);

        $this->assertEquals(1, (int) $tugas->fresh()->STATUS);
        $this->assertEquals('Feature Test Selesai', $tugas->fresh()->DESK_TUGAS);

        // Delete tugas
        $this->actingAs($user)->deleteJson('/deleteTugas/' . $tugas->id)->assertStatus(200);
        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);

        // Delete catatan
        $this->actingAs($user)->deleteJson('/deleteCatatan/' . $catatan->id)->assertStatus(200);
        $this->assertDatabaseMissing('jadwalharian', ['id' => $catatan->id]);
    }

    public function test_user_can_search_with_keyword_status_and_priority_filters(): void
    {
        $user = Users::factory()->create();

        $catatan = Catatan::create([
            'users_id' => $user->id,
            'kategori_id' => $this->kategoriA->id,
            'HARI' => '2026-12-30',
            'KEGIATAN' => 'Persiapan Presentasi Akhir',
        ]);

        Tugas::create([
            'jadwalharian_id' => $catatan->id,
            'users_id' => $user->id,
            'DESK_TUGAS' => 'Susun Slide Demo StudyBuddy',
            'TENGGAT_WAKTU' => '2026-12-31 15:00:00',
            'STATUS' => 0,
            'Skala_Prioritas' => 1,
        ]);

        $response = $this->actingAs($user)->get('/search?q=Presentasi&kategoriFilter=' . $this->kategoriA->id . '&statusFilter=0&prioritasFilter=1');
        $response->assertStatus(200);
        $response->assertSee('Persiapan Presentasi Akhir');
        $response->assertSee('Susun Slide Demo StudyBuddy');
    }

    public function test_user_cannot_view_edit_or_delete_another_users_data_idor(): void
    {
        $userA = Users::factory()->create();
        $userB = Users::factory()->create();

        $catatanA = Catatan::create([
            'users_id' => $userA->id,
            'kategori_id' => $this->kategoriA->id,
            'HARI' => '2026-12-30',
            'KEGIATAN' => 'Catatan Rahasia User A',
        ]);

        $tugasA = Tugas::create([
            'jadwalharian_id' => $catatanA->id,
            'users_id' => $userA->id,
            'DESK_TUGAS' => 'Tugas Rahasia User A',
            'TENGGAT_WAKTU' => '2026-12-31 12:00:00',
            'STATUS' => 0,
            'Skala_Prioritas' => 1,
        ]);

        Pengingat::create([
            'users_id' => $userA->id,
            'TANGGAL_PENGINGAT' => '2026-12-31 10:00:00',
            'JUDUL_PENGINGAT' => 'Pengingat Rahasia A',
            'KETERANGAN' => 'Hanya boleh dilihat User A',
        ]);

        // User B cannot update/delete User A's catatan
        $this->actingAs($userB)->put('/updateCatatan/' . $catatanA->id, [
            'hari' => '2026-12-31',
            'kegiatan' => 'Hacked',
            'kategori' => $this->kategoriA->id,
        ])->assertStatus(403);

        $this->actingAs($userB)->putJson('/catatan/' . $catatanA->id . '/update-kategori', [
            'kategori_id' => $this->kategoriB->id,
        ])->assertStatus(403);

        $this->actingAs($userB)->deleteJson('/deleteCatatan/' . $catatanA->id)->assertStatus(403);

        // User B cannot inject tugas into User A's catatan
        $this->actingAs($userB)->postJson('/storeTugas', [
            'DESK_TUGAS' => 'Injected Task',
            'TENGGAT_WAKTU' => '2026-12-31 15:00:00',
            'STATUS' => 0,
            'Skala_Prioritas' => 1,
            'jadwalharian_id' => $catatanA->id,
            'usersId' => $userA->id,
        ])->assertStatus(403);

        // User B cannot edit or delete User A's tugas
        $this->actingAs($userB)->putJson('/tugas/' . $tugasA->id, [
            'DESK_TUGAS' => 'Hacked Task',
            'TENGGAT_WAKTU' => '2026-12-31 15:00:00',
            'STATUS' => 1,
        ])->assertStatus(403);

        $this->actingAs($userB)->deleteJson('/deleteTugas/' . $tugasA->id)->assertStatus(403);

        // User B cannot see User A's catatan in search
        $searchResponse = $this->actingAs($userB)->post('/search', [
            'kategoriFilter' => $this->kategoriA->id,
        ]);
        $searchResponse->assertStatus(200);
        $searchResponse->assertDontSee('Catatan Rahasia User A');

        // User B cannot see User A's pengingat in notifikasi
        $notifResponse = $this->actingAs($userB)->get('/notifikasi');
        $notifResponse->assertStatus(200);
        $notifResponse->assertDontSee('Pengingat Rahasia A');
    }
}
