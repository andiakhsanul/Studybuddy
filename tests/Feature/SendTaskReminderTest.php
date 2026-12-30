<?php

namespace Tests\Feature;

use App\Models\Catatan;
use App\Models\Kategori;
use App\Models\Tugas;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendTaskReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminder_sends_once_and_marks_reminded_at(): void
    {
        Mail::fake();

        $user = Users::factory()->create();
        $kategori = Kategori::create(['Nama_Kategori' => 'Akademik']);
        $catatan = Catatan::create([
            'users_id' => $user->id,
            'kategori_id' => $kategori->id,
            'HARI' => Carbon::today()->toDateString(),
            'KEGIATAN' => 'Kuliah Pagi',
        ]);

        $tugas = Tugas::create([
            'jadwalharian_id' => $catatan->id,
            'users_id' => $user->id,
            'DESK_TUGAS' => 'Kumpulkan Kuis',
            'TENGGAT_WAKTU' => Carbon::now()->addMinutes(3),
            'STATUS' => 0,
            'Skala_Prioritas' => 1,
        ]);

        // First run marks reminded_at
        $this->artisan('send:task-reminder')->assertSuccessful();
        $this->assertNotNull($tugas->fresh()->reminded_at);

        $firstRemindedAt = $tugas->fresh()->reminded_at->toDateTimeString();

        // Second run does not re-update reminded_at (no spam loop)
        $this->travel(1)->minutes();
        $this->artisan('send:task-reminder')->assertSuccessful();
        $this->assertEquals($firstRemindedAt, $tugas->fresh()->reminded_at->toDateTimeString());
    }
}
