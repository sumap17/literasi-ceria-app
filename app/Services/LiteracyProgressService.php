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
     * Periksa tugas yang melewati batas_waktu dan ubah status menjadi "terlambat"
     * beserta notifikasi otomatis sesuai PRD FR-10 & FR-11.
     */
    public function syncOverdueAssignments(): void
    {
        $overdueAssignments = Assignment::query()
            ->where('status', 'belum_dikerjakan')
            ->whereNotNull('batas_waktu')
            ->whereDate('batas_waktu', '<', Carbon::today())
            ->get();

        foreach ($overdueAssignments as $assignment) {
            $assignment->update(['status' => 'terlambat']);

            $alreadyNotified = AppNotification::query()
                ->where('tugas_kelas_id', $assignment->id)
                ->where('jenis', 'terlambat')
                ->exists();

            if (! $alreadyNotified) {
                AppNotification::create([
                    'tugas_kelas_id' => $assignment->id,
                    'penerima' => 'semua',
                    'jenis' => 'terlambat',
                    'judul' => "⚠️ Tugas Melewati Batas Waktu: {$assignment->judul}",
                    'pesan' => "Tugas Kelas {$assignment->tingkat_kelas} \"{$assignment->judul}\" telah melewati batas waktu ({$assignment->batas_waktu?->format('d M Y')}). Yuk segera selesaikan!",
                    'sudah_dibaca' => false,
                    'terkirim_fcm' => false,
                ]);
            }
        }
    }

    /**
     * Hitung ringkasan progres nyata dari tabel riwayat_latihan, lencana, dan notifikasi.
     */
    public function summary(?string $moduleFilter = null, ?int $gradeFilter = null): array
    {
        $this->syncOverdueAssignments();

        $baseQuery = PracticeLog::query()
            ->when($moduleFilter, fn ($q) => $q->where('jenis_modul', $moduleFilter))
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter));

        $totalStars = (int) (clone $baseQuery)->sum('bintang_didapat');
        $todayStars = (int) PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->whereDate('waktu_latihan', Carbon::today())
            ->sum('bintang_didapat');

        $totalCorrect = (int) (clone $baseQuery)->where('apakah_benar', true)->count();
        $totalAttempts = (int) (clone $baseQuery)->count();
        $membacaCorrect = (int) PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->where('jenis_modul', 'membaca')
            ->where('apakah_benar', true)
            ->count();
        $menulisCorrect = (int) PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->where('jenis_modul', 'menulis')
            ->where('apakah_benar', true)
            ->count();
        $gameCorrect = (int) PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->where('jenis_modul', 'game')
            ->where('apakah_benar', true)
            ->count();

        $masteredLetters = PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->where('apakah_benar', true)
            ->pluck('nilai_target')
            ->map(fn ($v) => strtoupper(mb_substr(trim((string) $v), 0, 1)))
            ->filter(fn ($ch) => preg_match('/^[A-Z]$/', $ch) === 1)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $streakDays = $this->calculateStreakDays($gradeFilter);
        $weeklyStars = $this->weeklyStarsSeries($moduleFilter, $gradeFilter);
        $badges = $this->evaluateBadges($totalStars, $membacaCorrect, $menulisCorrect, $gameCorrect);
        $unreadNotifications = AppNotification::query()->where('sudah_dibaca', false)->count();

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
     * Papan Peringkat Kelas 1–6 berdasarkan akumulasi bintang nyata (PRD FR-09).
     */
    public function classLeaderboard(): array
    {
        $rows = PracticeLog::query()
            ->selectRaw('tingkat_kelas, SUM(bintang_didapat) as total_bintang, SUM(CASE WHEN apakah_benar = 1 THEN 1 ELSE 0 END) as total_benar')
            ->groupBy('tingkat_kelas')
            ->get()
            ->keyBy('tingkat_kelas');

        $board = [];
        for ($grade = 1; $grade <= 6; $grade++) {
            $row = $rows->get($grade);
            $board[] = [
                'tingkat_kelas' => $grade,
                'nama_kelas' => "Kelas {$grade}",
                'total_bintang' => (int) ($row->total_bintang ?? 0),
                'total_benar' => (int) ($row->total_benar ?? 0),
            ];
        }

        usort($board, function (array $a, array $b) {
            if ($b['total_bintang'] !== $a['total_bintang']) {
                return $b['total_bintang'] <=> $a['total_bintang'];
            }

            return $a['tingkat_kelas'] <=> $b['tingkat_kelas'];
        });

        return array_values(array_map(function (array $item, int $index) {
            $item['peringkat'] = $index + 1;

            return $item;
        }, $board, array_keys($board)));
    }

    /**
     * Hitung hari beruntun (streak) berdasarkan tanggal waktu_latihan di database.
     */
    public function calculateStreakDays(?int $gradeFilter = null): int
    {
        $dates = PracticeLog::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->selectRaw('DATE(waktu_latihan) as d')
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
                ->whereDate('waktu_latihan', $day)
                ->when($moduleFilter, fn ($q) => $q->where('jenis_modul', $moduleFilter))
                ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
                ->sum('bintang_didapat');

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
                $current = match ($badge->jenis_syarat) {
                    'stars' => $totalStars,
                    'membaca' => $membaca,
                    'menulis' => $menulis,
                    'game' => $game,
                    'all_modules' => ($membaca > 0 ? 1 : 0) + ($menulis > 0 ? 1 : 0) + ($game > 0 ? 1 : 0),
                    default => 0,
                };

                $earned = $current >= $badge->nilai_syarat;
                $remaining = max(0, $badge->nilai_syarat - $current);

                $statusText = $earned
                    ? 'Sudah didapat'
                    : match ($badge->jenis_syarat) {
                        'stars' => "Butuh {$remaining} bintang lagi",
                        'membaca' => "Baca {$remaining} lagi",
                        'menulis' => "Tulis {$remaining} lagi",
                        'game' => "Main {$remaining} game lagi",
                        'all_modules' => "Coba {$remaining} modul lagi",
                        default => 'Belum didapat',
                    };

                return [
                    'id' => $badge->id,
                    'code' => $badge->kode,
                    'name' => $badge->nama,
                    'description' => $badge->deskripsi,
                    'icon' => $badge->ikon,
                    'earned' => $earned,
                    'current' => $current,
                    'target' => $badge->nilai_syarat,
                    'status_text' => $statusText,
                ];
            })
            ->all();
    }

    /**
     * Perbarui progres tugas guru ketika siswa menyelesaikan latihan benar.
     */
    public function recordAssignmentProgress(?int $assignmentId, string $moduleType, int $gradeLevel): ?Assignment
    {
        $assignment = $assignmentId
            ? Assignment::find($assignmentId)
            : Assignment::query()
                ->whereIn('status', ['belum_dikerjakan', 'terlambat'])
                ->where('tingkat_kelas', $gradeLevel)
                ->where(function ($q) use ($moduleType) {
                    $q->where('jenis_modul', 'semua')->orWhere('jenis_modul', $moduleType);
                })
                ->orderBy('batas_waktu')
                ->first();

        if (! $assignment || $assignment->status === 'selesai') {
            return $assignment;
        }

        $assignment->jumlah_selesai = min($assignment->jumlah_target, $assignment->jumlah_selesai + 1);
        if ($assignment->jumlah_selesai >= $assignment->jumlah_target) {
            $assignment->status = 'selesai';

            AppNotification::create([
                'tugas_kelas_id' => $assignment->id,
                'penerima' => 'semua',
                'jenis' => 'prestasi',
                'judul' => '🎉 Tugas Selesai!',
                'pesan' => "Hebat! Tugas \"{$assignment->judul}\" sudah tuntas ({$assignment->jumlah_selesai} dari {$assignment->jumlah_target}).",
                'sudah_dibaca' => false,
                'terkirim_fcm' => false,
            ]);
        }
        $assignment->save();

        return $assignment;
    }
}
