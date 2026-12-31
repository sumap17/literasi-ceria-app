<?php

namespace Tests\Unit;

use App\Services\HandwritingAiService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HandwritingAiServiceTest extends TestCase
{
    public function test_ai_service_reports_connected_when_fastapi_vit_is_healthy(): void
    {
        config(['ai.enabled' => true, 'ai.service_url' => 'http://127.0.0.1:8001']);

        Http::fake([
            'http://127.0.0.1:8001/health' => Http::response([
                'status' => 'ok',
                'model_loaded' => true,
                'val_accuracy_percent' => 97.5,
            ], 200),
        ]);

        $service = new HandwritingAiService();
        $status = $service->status();

        $this->assertTrue($status['terhubung']);
        $this->assertTrue($status['model_loaded']);
        $this->assertSame(97.5, $status['val_accuracy_percent']);
        $this->assertSame('Vision Transformer (ViT)', $status['arsitektur']['model']);
        $this->assertSame('OpenCV', $status['arsitektur']['preprocessing']);
    }

    public function test_ai_service_reports_honest_unconnected_status_when_disabled_or_offline(): void
    {
        config(['ai.enabled' => false]);

        $service = new HandwritingAiService();
        $status = $service->status();

        $this->assertFalse($status['terhubung']);
        $this->assertStringContainsString('FastAPI', $status['status_label']);
        $this->assertSame('Vision Transformer (ViT)', $status['arsitektur']['model']);
    }
}
