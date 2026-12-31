<?php

namespace Tests\Unit;

use App\Models\Assignment;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AssignmentProgressTest extends TestCase
{
    public function test_progress_percent_calculates_accurately_and_handles_zero_target(): void
    {
        $zero = new Assignment(['jumlah_target' => 0, 'jumlah_selesai' => 0]);
        $partial = new Assignment(['jumlah_target' => 3, 'jumlah_selesai' => 2]);
        $done = new Assignment(['jumlah_target' => 3, 'jumlah_selesai' => 5]);

        $this->assertSame(0, $zero->progressPercent());
        $this->assertSame(67, $partial->progressPercent());
        $this->assertSame(100, $done->progressPercent());
    }

    public function test_is_overdue_detects_past_due_unfinished_assignment_only(): void
    {
        $overdue = new Assignment([
            'status' => 'belum_dikerjakan',
            'batas_waktu' => Carbon::yesterday(),
        ]);
        $completedPast = new Assignment([
            'status' => 'selesai',
            'batas_waktu' => Carbon::yesterday(),
        ]);
        $upcoming = new Assignment([
            'status' => 'belum_dikerjakan',
            'batas_waktu' => Carbon::tomorrow(),
        ]);

        $this->assertTrue($overdue->isOverdue());
        $this->assertSame('Terlambat', $overdue->statusLabel());
        $this->assertFalse($completedPast->isOverdue());
        $this->assertSame('Selesai', $completedPast->statusLabel());
        $this->assertFalse($upcoming->isOverdue());
        $this->assertSame('Belum Dikerjakan', $upcoming->statusLabel());
    }
}
