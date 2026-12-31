<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Badge;
use App\Models\PracticeLog;
use Illuminate\Support\Carbon;

class LiteracyProgressService
{
    public const DAILY_MISSION_TARGET = 5;

    /**
     * Hitung ringkasan progres nyata dari tabel practice_logs, badges, dan app_notifications.
     */
    public function summary(?string $moduleFilter = null, ?int $gradeFilter = null): array
    {
        $baseQuery = PracticeLog::query()
            ->when($moduleFilter, fn ($q) => $q->where('module_type', $moduleFilter))
            ->when($gradeFilter, fn ($q) => $q->where('grade_level', $gradeFilter));

        $totalStars = (int) (clone $baseQuery)->sum('stars_earned');
        $todayStars = (int) PracticeLog::query()
            ->whereDate('practiced_at', Carbon::today())
            ->sum('stars_earned');

        $totalCorrect = (int) (clone $baseQuery)->where('is_correct', true)->count();
        $totalAttempts = (int) (clone $baseQuery)->count();
        $membacaCorrect = (int) PracticeLog::query()
            ->where('module_type', 'membaca')
            ->where('is_correct', true)
            ->count();
        $menulisCorrect = (int) PracticeLog::query()
            ->where('module_type', 'menulis')
            ->where('is_correct', true)
            ->count();
        $gameCorrect = (int) PracticeLog::query()
            ->where('module_type', 'game')
            ->where('is_correct', true)
            ->count();

        $masteredLetters = PracticeLog::query()
            ->where('is_correct', true)
            ->pluck('target_value')
            ->map(fn ($v) => strtoupper(mb_substr(trim((string) $v), 0, 1)))
            ->filter(fn ($ch) => preg_match('/^[A-Z]$/', $ch) === 1)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $streakDays = $this->calculateStreakDays();
        $weeklyStars = $this->weeklyStarsSeries($moduleFilter, $gradeFilter);
        $badges = $this->evaluateBadges($totalStars, $membacaCorrect, $menulisCorrect, $gameCorrect);
        $unreadNotifications = AppNotification::query()->where('is_read', false)->count();

        return [
            'total_stars' => $totalStars,
            'today_stars' => $todayStars,
            'daily_mission_target' => self::DAILY_MISSION_TARGET,
            'daily_mission_percent' => (int) min(100, round(($todayStars / self::DAILY_MISSION_TARGET) * 100)),
            'streak_days' => $streakDays,
            'mastered_letters' => $masteredLetters,
            'mastered_letters_count' => count($masteredLetters),
            'total_letters' => 26,
            'total_correct' => $totalCorrect,
            'total_attempts' => $totalAttempts,
            'membaca_correct' => $membacaCorrect,
            'menulis_correct' => $menulisCorrect,
            'game_correct' => $gameCorrect,
            'weekly_stars' => $weeklyStars,
            'badges' => $badges,
            'unread_notifications' => $unreadNotifications,
        ];
    }

    /**
     * Hitung hari beruntun (streak) berdasarkan tanggal practiced_at di database.
     */
    public function calculateStreakDays(): int
    {
        $dates = PracticeLog::query()
            ->selectRaw('DATE(practiced_at) as d')
            ->distinct()
            ->orderByDesc('d')
            ->pluck('d')
            ->map(fn ($d) => Carbon::parse($d)->startOfDay())
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $cursor = Carbon::today();
        if ($dates->first()->lt($cursor->copy()->subDay())) {
            return 0;
        }

        if ($dates->first()->equalTo($cursor->copy()->subDay())) {
            $cursor = $cursor->copy()->subDay();
        }

        $streak = 0;
        foreach ($dates as $date) {
            if ($date->equalTo($cursor)) {
                $streak++;
                $cursor = $cursor->copy()->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Seri grafik bintang 7 hari terakhir (Sen..Min).
     */
    public function weeklyStarsSeries(?string $moduleFilter = null, ?int $gradeFilter = null): array
    {
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $series = [];
        $maxStars = 1;

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $stars = (int) PracticeLog::query()
                ->whereDate('practiced_at', $day)
                ->when($moduleFilter, fn ($q) => $q->where('module_type', $moduleFilter))
                ->when($gradeFilter, fn ($q) => $q->where('grade_level', $gradeFilter))
                ->sum('stars_earned');

            if ($stars > $maxStars) {
                $maxStars = $stars;
            }

            $series[] = [
                'date' => $day->toDateString(),
                'label' => $dayNames[$day->dayOfWeek],
                'stars' => $stars,
            ];
        }

        return array_map(function (array $item) use ($maxStars) {
            $item['height_percent'] = $item['stars'] > 0
                ? (int) max(18, round(($item['stars'] / $maxStars) * 100))
                : 6;
            $item['is_peak'] = $item['stars'] > 0 && $item['stars'] === $maxStars;

            return $item;
        }, $series);
    }

    /**
     * Evaluasi 5 lencana resmi berdasarkan capaian nyata di database.
     */
    public function evaluateBadges(int $totalStars, int $membaca, int $menulis, int $game): array
    {
        return Badge::query()
            ->orderBy('id')
            ->get()
            ->map(function (Badge $badge) use ($totalStars, $membaca, $menulis, $game) {
                $current = match ($badge->requirement_type) {
                    'stars' => $totalStars,
                    'membaca' => $membaca,
                    'menulis' => $menulis,
                    'game' => $game,
                    'all_modules' => ($membaca > 0 ? 1 : 0) + ($menulis > 0 ? 1 : 0) + ($game > 0 ? 1 : 0),
                    default => 0,
                };

                $earned = $current >= $badge->requirement_value;
                $remaining = max(0, $badge->requirement_value - $current);

                $statusText = $earned
                    ? 'Sudah didapat'
                    : match ($badge->requirement_type) {
                        'stars' => "Butuh {$remaining} bintang lagi",
                        'membaca' => "Baca {$remaining} lagi",
                        'menulis' => "Tulis {$remaining} lagi",
                        'game' => "Main {$remaining} game lagi",
                        'all_modules' => "Coba {$remaining} modul lagi",
                        default => 'Belum didapat',
                    };

                return [
                    'id' => $badge->id,
                    'code' => $badge->code,
                    'name' => $badge->name,
                    'description' => $badge->description,
                    'icon' => $badge->icon,
                    'earned' => $earned,
                    'current' => $current,
                    'target' => $badge->requirement_value,
                    'status_text' => $statusText,
                ];
            })
            ->all();
    }

    /**
     * Perbarui progres tugas guru aktif ketika siswa menyelesaikan latihan benar.
     */
    public function recordAssignmentProgress(?int $assignmentId, string $moduleType, int $gradeLevel): ?Assignment
    {
        $assignment = $assignmentId
            ? Assignment::find($assignmentId)
            : Assignment::query()
                ->where('status', 'aktif')
                ->where('grade_level', $gradeLevel)
                ->where(function ($q) use ($moduleType) {
                    $q->where('module_type', 'semua')->orWhere('module_type', $moduleType);
                })
                ->orderBy('due_date')
                ->first();

        if (! $assignment || $assignment->status === 'selesai') {
            return $assignment;
        }

        $assignment->completed_count = min($assignment->target_count, $assignment->completed_count + 1);
        if ($assignment->completed_count >= $assignment->target_count) {
            $assignment->status = 'selesai';

            AppNotification::create([
                'assignment_id' => $assignment->id,
                'type' => 'prestasi',
                'title' => '🎉 Tugas Selesai!',
                'message' => "Hebat! Tugas \"{$assignment->title}\" sudah tuntas ({$assignment->completed_count} dari {$assignment->target_count}).",
                'is_read' => false,
            ]);
        }
        $assignment->save();

        return $assignment;
    }
}
