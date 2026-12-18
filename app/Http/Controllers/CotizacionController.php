<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\CotizacionActividad;
use App\Services\CotizacionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CotizacionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Mostrar todas las cotizaciones (solo admin).
     */
    public function index()
    {
        $this->authorize('viewAny', Cotizacion::class);
        $cotizaciones = Cotizacion::all();

        return response()->json($cotizaciones);
    }

    /**
     * Crear una cotización y devolver las tres propuestas calculadas.
     */
    public function store(Request $request, CotizacionService $cotizador)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'area_privada' => 'required|numeric|min:1',
            'num_habitaciones' => 'required|integer|min:1',
            'num_banos' => 'required|integer|min:1',
            'tiene_mueble_alto_cocina' => 'required|boolean',
            'tiene_barra_auxiliar' => 'required|boolean',
            'nombre_proyecto' => 'nullable|string|max:255',
            'fecha_entrega' => 'nullable|date',
        ]);

        // tipo_obra siempre es obra gris
        $validated['tipo_obra'] = 'obra gris';

        try {
            $cotizacion = Cotizacion::create($validated);

            $propuestas = $cotizador->calcularPropuestas($validated);

            return response()->json([
                'mensaje' => 'Cotización creada. Selecciona una propuesta.',
                'cotizacion' => $cotizacion,
                'propuestas' => $propuestas,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creando cotización: '.$e->getMessage());

            return response()->json([
                'error' => 'No se pudo guardar la cotización.',
                'detalle' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Genera y descarga el PDF de cotización para una propuesta específica.
     */
    public function descargarPdf(Request $request, $id, $tipo, CotizacionService $cotizador)
    {
        $tipos = ['light', 'elemental', 'estandar', 'experto', 'maestro'];
        if (! in_array($tipo, $tipos)) {
            abort(404, 'Tipo de propuesta inválido.');
        }

        $cotizacion = Cotizacion::findOrFail($id);

        $numHabitaciones = max(1, (int) $request->query('h', 1));

        $datos = [
            'area_privada' => $cotizacion->area_privada,
            'num_banos' => $cotizacion->num_banos ?? 1,
            'num_habitaciones' => $numHabitaciones,
            'tiene_mueble_alto_cocina' => $cotizacion->tiene_mueble_alto_cocina ?? true,
            'tiene_barra_auxiliar' => $cotizacion->tiene_barra_auxiliar ?? true,
        ];

        $propuestas = $cotizador->calcularPropuestas($datos);
        $propuestaBase = $propuestas[$tipo];
        $propuesta = $propuestaBase;

        // Los bonos de bienvenida forman parte de la línea y también se
        // listan como actividades de la propuesta (sin precios).
        $propuesta['detalle'] = $cotizador->combinarDetalleConBonus(
            $propuestaBase['detalle'] ?? [],
            $propuestaBase
        );

        $customActs = CotizacionActividad::where('cotizacion_id', $cotizacion->id)
            ->where('tipo_plan', $tipo)
            ->get();

        $personalizada = $customActs->isNotEmpty();

        if ($personalizada) {
            $detalle = $customActs->map(fn ($a) => [
                'categoria' => $a->categoria,
                'descripcion' => $a->descripcion,
                'unidad' => $a->unidad,
                'cantidad' => (float) $a->cantidad,
                'valor_unitario' => (int) round((float) $a->valor_unitario),
                'vr_total' => (int) round((float) $a->vr_total),
                'es_adicional' => (bool) $a->es_adicional,
                'es_bonus' => (bool) $a->es_bonus,
            ])->toArray();

            $detalle = $cotizador->combinarDetalleConBonus($detalle, $propuestaBase);

            $subtotal = array_reduce($detalle, fn ($s, $d) => $s + $d['vr_total'], 0);
            $aplicarAIU = $tipo !== 'maestro';
            $totales = $cotizador->calcularTotalesAIU($subtotal, (float) ($cotizacion->area_privada ?: 1), $aplicarAIU);

            $propuesta = [
                'tipo' => $tipo,
                'subtotal' => $totales['subtotal'],
                'administracion_12pct' => $totales['administracion'],
                'imprevistos_3pct' => $totales['imprevistos'],
                'utilidad_4pct' => $totales['utilidad'],
                'iva_sobre_u_19pct' => $totales['iva_utilidad'],
                'vr_total' => $totales['total'],
                'vr_total_formateado' => $totales['total_formateado'],
                'precio_m2_formateado' => $totales['precio_m2_formateado'],
                'detalle' => $detalle,
            ];
        }

        $pdf = Pdf::loadView('cotizacion-pdf', compact('cotizacion', 'propuesta', 'numHabitaciones', 'personalizada'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi' => 150,
            ]);

        // Renderizamos una sola vez para poder agregar la numeración de páginas.
        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $fontMetrics = $dompdf->getFontMetrics();
        $font = $fontMetrics->getFont('DejaVu Sans', 'normal');
        $pageLabel = 'Página {PAGE_NUM} de {PAGE_COUNT}';
        $pageLabelWidth = $fontMetrics->getTextWidth('Página 00 de 00', $font, 8);

        $canvas->page_text(
            $canvas->get_width() - $pageLabelWidth - 28,
            $canvas->get_height() - 22,
            $pageLabel,
            $font,
            8,
            [0.42, 0.42, 0.42]
        );

        $filename = 'cotizacion-'.strtoupper($tipo).'-'.$cotizacion->id.'.pdf';

        return $pdf->download($filename);
    }

    /**
     * El cliente selecciona una propuesta → notificar al admin por WhatsApp.
     */
    public function seleccionarPlan(Request $request, $id)
    {
        $request->validate([
            'tipo_propuesta' => 'required|in:light,elemental,estandar,experto,maestro',
            'vr_total' => 'required|numeric',
            'precio_m2' => 'nullable|numeric',
        ]);

        try {
            $cotizacion = Cotizacion::findOrFail($id);

            $nombrePropuesta = ucfirst($request->input('tipo_propuesta'));
            $vrTotal = number_format($request->input('vr_total'), 0, ',', '.');
            $precioM2 = $request->input('precio_m2')
                ? number_format($request->input('precio_m2'), 0, ',', '.')
                : 'N/A';

            // Cálculo visual de puertas sumando baños y habitaciones
            $puertasCalculadas = $cotizacion->num_banos + $cotizacion->num_habitaciones;

            $mensaje = "🔔 *Nueva Postulación de Proyecto*\n\n"
                ."👤 *Cliente:* {$cotizacion->nombre} {$cotizacion->apellido}\n"
                ."📞 *Teléfono:* {$cotizacion->telefono}\n"
                ."✉️ *Email:* {$cotizacion->email}\n"
                .'🏗️ *Proyecto:* '.($cotizacion->nombre_proyecto ?? 'N/A')."\n"
                ."📐 *Área:* {$cotizacion->area_privada} m²\n"
                ."🛏️ *Habitaciones:* {$cotizacion->num_habitaciones} | "
                ."🚿 *Baños:* {$cotizacion->num_banos}\n"
                ."🚪 *(Puertas calculadas:* {$puertasCalculadas})\n"
                ."📋 *Propuesta Elegida:* {$nombrePropuesta}\n"
                ."💰 *Valor Total:* \${$vrTotal}\n"
                ."📊 *Precio/m²:* \${$precioM2}";

            $token = env('WHATSAPP_TOKEN');
            $phoneId = env('WHATSAPP_PHONE_ID');
            $adminPhone = env('WHATSAPP_ADMIN_PHONE');

            $response = Http::withToken($token)->post(
                "https://graph.facebook.com/v17.0/{$phoneId}/messages",
                [
                    'messaging_product' => 'whatsapp',
                    'to' => $adminPhone,
                    'type' => 'text',
                    'text' => ['body' => $mensaje],
                ]
            );

            if ($response->successful()) {
                return response()->json(['mensaje' => 'Administrador notificado con éxito.']);
            }

            Log::error('Error WhatsApp API: '.$response->body());

            return response()->json(['error' => 'No se pudo enviar el WhatsApp al administrador.'], 500);

        } catch (\Exception $e) {
            Log::error('Excepción seleccionando propuesta: '.$e->getMessage());

            return response()->json(['error' => 'Error interno procesando la selección.'], 500);
        }
    }
}
