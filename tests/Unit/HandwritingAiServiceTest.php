<?php

namespace Tests\Unit;

use App\Services\HandwritingAiService;
use Tests\TestCase;

class HandwritingAiServiceTest extends TestCase
{
    public function test_ai_service_reports_honest_unconnected_vit_architecture(): void
    {
        $service = new HandwritingAiService();
        $status = $service->status();

        $this->assertFalse($status['terhubung']);
        $this->assertStringContainsString('FastAPI', $status['status_label']);
        $this->assertSame('Vision Transformer (ViT)', $status['arsitektur']['model']);
        $this->assertSame('OpenCV', $status['arsitektur']['preprocessing']);
    }
}
