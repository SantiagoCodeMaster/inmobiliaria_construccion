<?php

namespace Tests\Feature;

use App\Models\Cotizacion;
use App\Models\CotizacionActividad;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CotizacionPdfTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin-pdf@example.com',
            'password' => bcrypt('password'),
            'is_admin' => 1,
        ]);
    }

    private function cotizacion(): Cotizacion
    {
        return Cotizacion::create([
            'nombre' => 'Gina',
            'apellido' => 'Díaz',
            'email' => 'gina@example.com',
            'telefono' => '3001234567',
            'tipo_obra' => 'obra gris',
            'area_privada' => 32.18,
            'num_habitaciones' => 2,
            'num_banos' => 2,
            'tiene_mueble_alto_cocina' => true,
            'tiene_barra_auxiliar' => true,
            'nombre_proyecto' => 'Proyecto Test',
        ]);
    }

    public function test_pdf_se_genera_con_actividades_personalizadas(): void
    {
        $cotizacion = $this->cotizacion();

        CotizacionActividad::create([
            'cotizacion_id' => $cotizacion->id,
            'tipo_plan' => 'experto',
            'categoria' => 'Pisos',
            'descripcion' => 'Actividad personalizada de prueba',
            'unidad' => 'm2',
            'cantidad' => 32.18,
            'valor_unitario' => 185000,
            'vr_total' => 5953300,
            'es_adicional' => false,
        ]);

        $response = $this->actingAs($this->user())
            ->get("/cotizacion/{$cotizacion->id}/pdf/experto?h=2");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_vista_pdf_muestra_precios_totales_y_porcentajes_de_pago(): void
    {
        $cotizacion = $this->cotizacion();

        $html = view('cotizacion-pdf', [
            'cotizacion' => $cotizacion,
            'numHabitaciones' => 2,
            'personalizada' => true,
            'propuesta' => [
                'tipo' => 'experto',
                'subtotal' => 1000000,
                'administracion_12pct' => 120000,
                'imprevistos_3pct' => 30000,
                'utilidad_4pct' => 40000,
                'iva_sobre_u_19pct' => 7600,
                'vr_total' => 1197600,
                'vr_total_formateado' => '$1.197.600',
                'precio_m2_formateado' => '$37.219/m²',
                'detalle' => [
                    [
                        'categoria' => 'Pisos',
                        'descripcion' => 'Actividad personalizada de prueba',
                        'unidad' => 'm2',
                        'cantidad' => 32.18,
                        'valor_unitario' => 185000,
                        'vr_total' => 5953300,
                    ],
                ],
            ],
        ])->render();

        $this->assertStringContainsString('Actividad personalizada de prueba', $html);
        $this->assertStringContainsString('Vr. unitario', $html);
        $this->assertStringContainsString('Vr. total', $html);
        $this->assertStringContainsString('45% de anticipo', $html);
        $this->assertStringContainsString('20% semana No. 7', $html);
        $this->assertStringContainsString('100%', $html);
    }
}
