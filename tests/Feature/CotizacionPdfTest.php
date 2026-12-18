<?php

namespace Tests\Feature;

use App\Models\Cotizacion;
use App\Models\CotizacionActividad;
use App\Models\User;
use App\Services\CotizacionService;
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

    public function test_vista_pdf_lista_actividades_sin_expone_precios_ni_aiu(): void
    {
        $cotizacion = $this->cotizacion();

        $html = view('cotizacion-pdf', [
            'cotizacion' => $cotizacion,
            'numHabitaciones' => 2,
            'personalizada' => true,
            'propuesta' => [
                'tipo' => 'estandar',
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
                        'descripcion' => 'Actividad confidencial de prueba',
                        'unidad' => 'm2',
                        'cantidad' => 32.18,
                        'valor_unitario' => 185000,
                        'vr_total' => 5953300,
                    ],
                ],
            ],
        ])->render();

        $texto = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');

        $this->assertStringContainsString('Línea ESTÁNDAR', $texto);
        $this->assertStringContainsString('$ 1.197.600', $texto);
        $this->assertStringContainsString('Actividades incluidas en la línea', $texto);
        $this->assertStringContainsString('Pisos', $texto);
        $this->assertStringContainsString('Actividad confidencial de prueba', $texto);
        $this->assertStringContainsString('Forma de pago', $texto);
        $this->assertStringContainsString('45% de anticipo', $texto);
        $this->assertStringContainsString('20% semana No. 7', $texto);
        $this->assertStringContainsString('100%', $texto);

        $this->assertStringNotContainsString('185.000', $texto);
        $this->assertStringNotContainsString('5.953.300', $texto);
        $this->assertStringNotContainsString('Vr. unitario', $texto);
        $this->assertStringNotContainsString('V. Unitario', $texto);
        $this->assertStringNotContainsString('V. Total', $texto);
        $this->assertStringNotContainsString('Vr. total', $texto);
        $this->assertStringNotContainsString('Subtotal actividades', $texto);
        $this->assertStringNotContainsString('Administración (12%)', $texto);
        $this->assertStringNotContainsString('Imprevistos (3%)', $texto);
        $this->assertStringNotContainsString('Utilidad (4%)', $texto);
        $this->assertStringNotContainsString('IVA sobre utilidad', $texto);
        $this->assertStringNotContainsString('Precio del m²', $texto);
        $this->assertStringNotContainsString('Bono de bienvenida', $texto);
    }

    public function test_data_de_linea_estandar_incluye_bono_y_total_coincide(): void
    {
        $cotizacion = $this->cotizacion();

        $datos = [
            'area_privada' => $cotizacion->area_privada,
            'num_banos' => $cotizacion->num_banos,
            'num_habitaciones' => $cotizacion->num_habitaciones,
            'tiene_mueble_alto_cocina' => $cotizacion->tiene_mueble_alto_cocina,
            'tiene_barra_auxiliar' => $cotizacion->tiene_barra_auxiliar,
        ];

        $esperado = app(CotizacionService::class)->calcularPropuestas($datos)['estandar'];

        $response = $this->actingAs($this->user())
            ->getJson("/admin/cotizaciones/{$cotizacion->id}/detalle/data/estandar");

        $response->assertOk();

        $json = $response->json();
        $suma = array_sum(array_column($json['detalle'], 'vr_total'));

        $this->assertNotEmpty($esperado['bonus_track']);
        $this->assertTrue(collect($json['detalle'])->contains('es_bonus', true));
        $this->assertSame($esperado['subtotal'], $suma);
    }

    public function test_linea_personalizada_incluye_y_recalcula_bonos_automaticamente(): void
    {
        $cotizacion = $this->cotizacion();
        $user = $this->user();

        $datos = [
            'area_privada' => $cotizacion->area_privada,
            'num_banos' => $cotizacion->num_banos,
            'num_habitaciones' => $cotizacion->num_habitaciones,
            'tiene_mueble_alto_cocina' => $cotizacion->tiene_mueble_alto_cocina,
            'tiene_barra_auxiliar' => $cotizacion->tiene_barra_auxiliar,
        ];

        $cotizador = app(CotizacionService::class);
        $esperado = $cotizador->calcularPropuestas($datos)['estandar'];
        $bonusTotal = array_sum(array_column($esperado['bonus_track'], 'vr_total'));

        // Simula una línea personalizada guardada antes de que los bonos se
        // incluyeran automáticamente en el editor.
        CotizacionActividad::create([
            'cotizacion_id' => $cotizacion->id,
            'tipo_plan' => 'estandar',
            'categoria' => 'Pisos',
            'descripcion' => 'Actividad personalizada de prueba',
            'unidad' => 'm2',
            'cantidad' => 10,
            'valor_unitario' => 50000,
            'vr_total' => 500000,
            'es_adicional' => true,
        ]);

        $subtotalEsperado = 500000 + $bonusTotal;
        $totalEsperado = $cotizador->calcularTotalesAIU($subtotalEsperado, (float) $cotizacion->area_privada, true)['total'];

        // data() debe agregar los bonos aunque no estén guardados.
        $data = $this->actingAs($user)
            ->getJson("/admin/cotizaciones/{$cotizacion->id}/detalle/data/estandar");
        $data->assertOk();
        $json = $data->json();

        $this->assertTrue($json['usando_personalizadas']);
        $this->assertTrue(collect($json['detalle'])->contains('es_bonus', true));
        $this->assertSame($subtotalEsperado, array_sum(array_column($json['detalle'], 'vr_total')));

        // edit() debe mostrar el total con los bonos recalculados.
        $edit = $this->actingAs($user)->get("/admin/cotizaciones/{$cotizacion->id}/detalle");
        $edit->assertOk();
        $edit->assertViewHas('propuestas', function (array $propuestas) use ($totalEsperado, $subtotalEsperado) {
            $propuesta = $propuestas['estandar'];

            return $propuesta['vr_total'] === $totalEsperado
                && array_sum(array_column($propuesta['detalle'], 'vr_total')) === $subtotalEsperado;
        });

        // recalcular() debe sumar los bonos aunque el frontend no los envíe.
        $recalcular = $this->actingAs($user)
            ->postJson("/admin/cotizaciones/{$cotizacion->id}/detalle/recalcular", [
                'tipo' => 'estandar',
                'actividades' => [[
                    'categoria' => 'Pisos',
                    'descripcion' => 'Actividad personalizada de prueba',
                    'unidad' => 'm2',
                    'cantidad' => 10,
                    'valor_unitario' => 50000,
                ]],
            ]);
        $recalcular->assertOk();
        $this->assertSame($totalEsperado, $recalcular->json('vr_total'));

        // save() debe persistir los bonos automáticamente con es_bonus.
        $save = $this->actingAs($user)
            ->postJson("/admin/cotizaciones/{$cotizacion->id}/detalle/save/estandar", [
                'actividades' => [[
                    'categoria' => 'Pisos',
                    'descripcion' => 'Actividad personalizada de prueba',
                    'unidad' => 'm2',
                    'cantidad' => 10,
                    'valor_unitario' => 50000,
                    'es_adicional' => true,
                ]],
            ]);
        $save->assertOk();

        $guardadas = CotizacionActividad::where('cotizacion_id', $cotizacion->id)
            ->where('tipo_plan', 'estandar')
            ->get();

        $this->assertCount(count($esperado['bonus_track']) + 1, $guardadas);
        $this->assertCount(count($esperado['bonus_track']), $guardadas->where('es_bonus', true));
    }
}
