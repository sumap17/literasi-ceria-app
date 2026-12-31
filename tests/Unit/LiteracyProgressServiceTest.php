<?php

namespace Tests\Unit;

use App\Models\PracticeLog;
use App\Services\LiteracyProgressService;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LiteracyProgressServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_streak_and_badges_calculate_from_real_practice_logs(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        // 2 hari beruntun (kemarin & hari ini) pada 3 modul berbeda
        PracticeLog::create([
            'mode' => 'kelas',
            'grade_level' => 1,
            'module_type' => 'membaca',
            'target_value' => 'B — Buku',
            'is_correct' => true,
            'stars_earned' => 1,
            'feedback_message' => 'Hebat!',
            'practiced_at' => Carbon::yesterday(),
        ]);

        PracticeLog::create([
            'mode' => 'kelas',
            'grade_level' => 1,
            'module_type' => 'menulis',
            'target_value' => 'D',
            'is_correct' => true,
            'stars_earned' => 1,
            'feedback_message' => 'Hebat!',
            'practiced_at' => Carbon::today(),
        ]);

        PracticeLog::create([
            'mode' => 'bebas',
            'grade_level' => 1,
            'module_type' => 'game',
            'game_type' => 'tangkap_huruf',
            'target_value' => 'A',
            'is_correct' => true,
            'stars_earned' => 1,
            'feedback_message' => 'Hebat!',
            'practiced_at' => Carbon::today(),
        ]);

        $service = new LiteracyProgressService();
        $summary = $service->summary();

        $this->assertSame(3, $summary['total_stars']);
        $this->assertSame(2, $summary['streak_days']);
        $this->assertSame(3, $summary['mastered_letters_count']);
        $this->assertCount(7, $summary['weekly_stars']);

        $badgesByCode = collect($summary['badges'])->keyBy('code');
        $this->assertTrue($badgesByCode['bintang_pertama']['earned']);
        $this->assertTrue($badgesByCode['pintar_semua']['earned']);
        $this->assertFalse($badgesByCode['pembaca_hebat']['earned']);
    }
}
