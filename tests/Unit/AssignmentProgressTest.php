<?php

namespace Tests\Unit;

use App\Models\Assignment;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AssignmentProgressTest extends TestCase
{
    public function test_progress_percent_calculates_accurately_and_handles_zero_target(): void
    {
        $zero = new Assignment(['target_count' => 0, 'completed_count' => 0]);
        $partial = new Assignment(['target_count' => 3, 'completed_count' => 2]);
        $done = new Assignment(['target_count' => 3, 'completed_count' => 5]);

        $this->assertSame(0, $zero->progressPercent());
        $this->assertSame(67, $partial->progressPercent());
        $this->assertSame(100, $done->progressPercent());
    }

    public function test_is_overdue_detects_past_due_active_assignment_only(): void
    {
        $overdue = new Assignment([
            'status' => 'aktif',
            'due_date' => Carbon::yesterday(),
        ]);
        $completedPast = new Assignment([
            'status' => 'selesai',
            'due_date' => Carbon::yesterday(),
        ]);
        $upcoming = new Assignment([
            'status' => 'aktif',
            'due_date' => Carbon::tomorrow(),
        ]);

        $this->assertTrue($overdue->isOverdue());
        $this->assertFalse($completedPast->isOverdue());
        $this->assertFalse($upcoming->isOverdue());
    }
}
