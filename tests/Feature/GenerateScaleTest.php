<?php

namespace Tests\Feature;

use Database\Seeders\ScaleDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateScaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_painel_dashboard_loads(): void
    {
        $this->get('/painel')->assertOk();
    }

    public function test_generate_scale_returns_expected_shape(): void
    {
        $this->seed(ScaleDemoSeeder::class);

        $response = $this->postJson('/generate-scale', [
            'week' => 25,
            'year' => 2026,
        ]);

        $response->assertOk()
            ->assertJsonPath('week', 25)
            ->assertJsonPath('year', 2026)
            ->assertJsonStructure([
                'scale' => [
                    'Leitura da Sentinela',
                    'Microfone Volante',
                    'Indicadores',
                    'Áudio e Vídeo',
                ],
            ]);

        $scale = $response->json('scale');
        $this->assertCount(1, $scale['Leitura da Sentinela']);
        $this->assertCount(2, $scale['Microfone Volante']);
        $this->assertCount(3, $scale['Indicadores']);
        $this->assertCount(2, $scale['Áudio e Vídeo']);
    }

    public function test_schedule_endpoint_matches_generated_scale(): void
    {
        $this->seed(ScaleDemoSeeder::class);

        $this->postJson('/generate-scale', [
            'week' => 10,
            'year' => 2026,
        ])->assertOk();

        $this->getJson('/schedule/10/2026')
            ->assertOk()
            ->assertJsonPath('week', 10)
            ->assertJsonPath('year', 2026)
            ->assertJsonStructure([
                'scale' => [
                    'Leitura da Sentinela',
                    'Microfone Volante',
                    'Indicadores',
                    'Áudio e Vídeo',
                ],
            ]);
    }
}
