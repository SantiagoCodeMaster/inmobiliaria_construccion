<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización {{ strtoupper($propuesta['tipo'] ?? '') }} - {{ $cotizacion->nombre_proyecto ?? 'Proyecto' }}</title>
    <style>
        @page {
            margin: 12mm 10mm 18mm 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #242424;
            background: #ffffff;
        }

        table {
            border-collapse: collapse;
        }

        .top-bar {
            height: 5px;
            background: #c9a961;
        }

        /* ================= ENCABEZADO ================= */
        .brand {
            width: 100%;
            background: #1a1a1a;
            color: #ffffff;
        }

        .brand td {
            padding: 13px 15px;
            vertical-align: middle;
        }

        .brand-left {
            width: 68%;
        }

        .brand-name {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.8px;
            color: #d8bd7a;
        }

        .brand-meta {
            font-size: 9.5px;
            color: #b9b9b9;
            margin-top: 2px;
        }

        .brand-tag {
            font-size: 10px;
            color: #ececec;
            margin-top: 5px;
            letter-spacing: 0.3px;
        }

        .brand-right {
            width: 32%;
            text-align: right;
            border-left: 1px solid #3a3a3a;
        }

        .doc-label {
            font-size: 9px;
            letter-spacing: 1.5px;
            color: #c9a961;
            text-transform: uppercase;
            font-weight: bold;
        }

        .doc-number {
            font-size: 17px;
            font-weight: bold;
            color: #ffffff;
            margin-top: 1px;
        }

        .doc-date {
            font-size: 9.5px;
            color: #b9b9b9;
            margin-top: 2px;
        }

        /* ================= DATOS CLIENTE / PROYECTO ================= */
        .info-wrap {
            width: 100%;
            margin-top: 9px;
        }

        .info-wrap > tbody > tr > td {
            vertical-align: top;
        }

        .info-cell {
            width: 48%;
            border: 1px solid #e2ded5;
            background: #faf9f6;
            padding: 8px 10px;
        }

        .info-spacer {
            width: 4%;
        }

        .info-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #8a6f3a;
            border-bottom: 1px solid #e2ded5;
            padding-bottom: 3px;
            margin-bottom: 4px;
        }

        .kv {
            width: 100%;
        }

        .kv td {
            font-size: 10px;
            padding: 1.5px 0;
            vertical-align: top;
        }

        .kv .k {
            width: 34%;
            color: #777777;
        }

        .kv .v {
            width: 66%;
            color: #1f1f1f;
            font-weight: bold;
            word-wrap: break-word;
        }

        /* ================= LÍNEA ELEGIDA ================= */
        .line-banner {
            width: 100%;
            margin-top: 9px;
            background: #2a2a2a;
            color: #ffffff;
        }

        .line-banner td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .lb-label {
            font-size: 8.5px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c9a961;
        }

        .lb-name {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #ffffff;
            margin-top: 1px;
        }

        .lb-right {
            text-align: right;
            width: 42%;
        }

        .lb-price {
            font-size: 17px;
            font-weight: bold;
            color: #d8bd7a;
        }

        .lb-m2 {
            font-size: 9.5px;
            color: #d6d6d6;
            margin-top: 1px;
        }

        .badge-personalizada {
            display: inline-block;
            background: #c9a961;
            color: #1a1a1a;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 3px;
            margin-bottom: 3px;
        }

        /* ================= NOTA ================= */
        .note {
            margin-top: 9px;
            background: #fff8e8;
            border: 1px solid #e6d3a3;
            border-left: 4px solid #c9a961;
            padding: 7px 10px;
            font-size: 10px;
            line-height: 1.45;
            color: #5a4a20;
        }

        .note strong {
            color: #3d3113;
        }

        /* ================= TÍTULOS DE SECCIÓN ================= */
        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #1a1a1a;
            border-bottom: 2px solid #c9a961;
            padding-bottom: 3px;
            margin: 13px 0 6px 0;
            page-break-after: avoid;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        /* ================= TABLA DE ACTIVIDADES ================= */
        .items {
            width: 100%;
        }

        .items thead {
            display: table-header-group;
        }

        .items thead th {
            background: #1a1a1a;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 6px 5px;
            border: 1px solid #333333;
            text-align: left;
        }

        .items thead th.center { text-align: center; }
        .items thead th.right  { text-align: right; }

        .items tbody td {
            padding: 5px 5px;
            border: 1px solid #e2ded5;
            font-size: 10.5px;
            vertical-align: top;
        }

        .items tbody tr {
            page-break-inside: avoid;
        }

        .items tbody tr.alt td {
            background: #faf9f6;
        }

        .items .num {
            width: 4%;
            text-align: center;
            color: #8a6f3a;
            font-weight: bold;
        }

        .items .desc {
            width: 44%;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .items .und {
            width: 7%;
            text-align: center;
            color: #555555;
        }

        .items .cant {
            width: 9%;
            text-align: right;
        }

        .items .vu {
            width: 16%;
            text-align: right;
            white-space: nowrap;
        }

        .items .vt {
            width: 18%;
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        /* Fila de capítulo */
        .cat-row {
            page-break-after: avoid;
        }

        .cat-row td {
            background: #2a2a2a !important;
            color: #e9dcc0;
            padding: 6px 6px;
            border: 1px solid #2a2a2a;
        }

        .cat-row .cat-num {
            width: 4%;
            text-align: center;
            font-weight: bold;
            color: #c9a961;
        }

        .cat-row .cat-name {
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cat-row .cat-count {
            font-size: 8.5px;
            font-weight: normal;
            color: #b9b09a;
            text-transform: none;
            letter-spacing: 0;
        }

        .badge-adicional {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #f0d58a;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 1px 4px;
            border-radius: 3px;
            margin-left: 4px;
        }

        /* ================= BONO DE BIENVENIDA ================= */
        .bonus-table {
            width: 100%;
            margin-bottom: 4px;
        }

        .bonus-table td {
            border: 1px solid #e2ded5;
            padding: 6px 8px;
            font-size: 9.5px;
            vertical-align: top;
        }

        .bonus-title {
            width: 32%;
            background: #faf9f6;
            font-weight: bold;
            color: #1f1f1f;
        }

        .bonus-items {
            width: 68%;
            color: #444444;
        }

        .bonus-items div {
            line-height: 1.45;
        }

        .bonus-note {
            font-size: 8.5px;
            color: #777777;
            margin-top: 2px;
        }

        /* ================= TOTALES ================= */
        .totals-wrap {
            width: 100%;
            margin-top: 9px;
            page-break-inside: avoid;
        }

        .totals-wrap > tbody > tr > td {
            vertical-align: top;
        }

        .totals-left {
            width: 42%;
            padding-right: 14px;
            font-size: 9.5px;
            color: #666666;
            line-height: 1.5;
        }

        .totals-left strong {
            color: #1f1f1f;
        }

        .totals-right {
            width: 58%;
        }

        .totals {
            width: 100%;
        }

        .totals td {
            padding: 4px 8px;
            font-size: 10px;
            border: 1px solid #e2ded5;
        }

        .totals .lbl {
            background: #faf9f6;
            color: #555555;
        }

        .totals .val {
            text-align: right;
            white-space: nowrap;
            font-weight: bold;
            color: #1f1f1f;
        }

        .totals tr.grand td {
            background: #1a1a1a;
            color: #d8bd7a;
            font-size: 12.5px;
            font-weight: bold;
            padding: 7px 8px;
            border: 1px solid #1a1a1a;
        }

        .totals tr.grand td.val {
            color: #ffffff;
            font-size: 13.5px;
        }

        /* ================= FORMA DE PAGO ================= */
        .pago {
            width: 100%;
            page-break-inside: avoid;
        }

        .pago thead th {
            background: #2a2a2a;
            color: #e9dcc0;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 5px 6px;
            border: 1px solid #333333;
            text-align: left;
        }

        .pago thead th.center { text-align: center; }
        .pago thead th.right  { text-align: right; }

        .pago tbody td {
            padding: 5px 6px;
            border: 1px solid #e2ded5;
            font-size: 10px;
            vertical-align: top;
        }

        .pago tbody tr:nth-child(even) td {
            background: #faf9f6;
        }

        .pago .cuota {
            width: 20%;
            font-weight: bold;
            color: #1f1f1f;
        }

        .pago .concepto {
            width: 47%;
            color: #555555;
        }

        .pago .pct {
            width: 9%;
            text-align: center;
            font-weight: bold;
            color: #8a6f3a;
            white-space: nowrap;
        }

        .pago .monto {
            width: 24%;
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        .pago tr.pago-total td {
            background: #f1ece1;
            font-weight: bold;
            border-top: 2px solid #c9a961;
        }

        /* ================= CAJAS INFORMATIVAS ================= */
        .box {
            border: 1px solid #e2ded5;
            border-left: 4px solid #c9a961;
            background: #faf9f6;
            padding: 7px 10px;
            margin-bottom: 7px;
            page-break-inside: avoid;
        }

        .box h4 {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1f1f1f;
            margin-bottom: 3px;
        }

        .box ul {
            margin-left: 13px;
        }

        .box li,
        .box p {
            font-size: 9.5px;
            line-height: 1.5;
            color: #444444;
        }

        /* ================= PIE ================= */
        .footer {
            width: 100%;
            margin-top: 13px;
            border-top: 2px solid #c9a961;
            padding-top: 8px;
            page-break-inside: avoid;
        }

        .footer > tbody > tr > td {
            vertical-align: top;
        }

        .footer-left {
            width: 62%;
            padding-right: 14px;
        }

        .footer-right {
            width: 38%;
            text-align: right;
        }

        .vigencia {
            display: inline-block;
            background: #c9a961;
            color: #1a1a1a;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 3px 8px;
            border-radius: 3px;
            margin-bottom: 5px;
        }

        .contacto {
            font-size: 9.5px;
            color: #555555;
            line-height: 1.6;
        }

        .contacto strong {
            color: #1f1f1f;
        }

        .firma-line {
            width: 78%;
            height: 1px;
            background: #8a8a8a;
            margin: 20px 0 4px auto;
        }

        .firma-label {
            font-size: 8.5px;
            color: #777777;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .generated {
            font-size: 8px;
            color: #999999;
            margin-top: 5px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

    <div class="top-bar"></div>

    {{-- ENCABEZADO EMPRESA --}}
    <table class="brand">
        <tr>
            <td class="brand-left">
                <div class="brand-name">CONSTRUCTORA ESCUADR ARQ SAS</div>
                <div class="brand-meta">NIT. 901.794.009-0 &middot; R&eacute;gimen Com&uacute;n</div>
                <div class="brand-tag">ACABADOS APARTAMENTO RECIBIDO EN OBRA GRIS</div>
            </td>
            <td class="brand-right">
                <div class="doc-label">Cotizaci&oacute;n</div>
                <div class="doc-number">No. {{ str_pad((string) $cotizacion->id, 4, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">{{ now()->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    {{-- DATOS DEL CLIENTE Y DEL PROYECTO --}}
    <table class="info-wrap">
        <tr>
            <td class="info-cell">
                <div class="info-title">Cliente</div>
                <table class="kv">
                    <tr>
                        <td class="k">Nombre</td>
                        <td class="v">{{ $cotizacion->nombre }} {{ $cotizacion->apellido }}</td>
                    </tr>
                    <tr>
                        <td class="k">Correo</td>
                        <td class="v">{{ $cotizacion->email }}</td>
                    </tr>
                    <tr>
                        <td class="k">Tel&eacute;fono</td>
                        <td class="v">{{ $cotizacion->telefono }}</td>
                    </tr>
                    <tr>
                        <td class="k">WhatsApp</td>
                        <td class="v">{{ $cotizacion->telefono }}</td>
                    </tr>
                </table>
            </td>
            <td class="info-spacer"></td>
            <td class="info-cell">
                <div class="info-title">Proyecto</div>
                <table class="kv">
                    <tr>
                        <td class="k">Proyecto</td>
                        <td class="v">{{ $cotizacion->nombre_proyecto ?? 'No especificado' }}</td>
                    </tr>
                    <tr>
                        <td class="k">&Aacute;rea privada</td>
                        <td class="v">{{ number_format((float) $cotizacion->area_privada, 2, ',', '.') }} m&sup2;</td>
                    </tr>
                    <tr>
                        <td class="k">Habitaciones</td>
                        <td class="v">{{ $numHabitaciones }}</td>
                    </tr>
                    <tr>
                        <td class="k">Ba&ntilde;os</td>
                        <td class="v">{{ $cotizacion->num_banos ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="k">Inicio de obra</td>
                        <td class="v">{{ $cotizacion->fecha_entrega ? $cotizacion->fecha_entrega->format('d/m/Y') : 'Por definir' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- LÍNEA ELEGIDA --}}
    @php
        $areaParaM2 = (float) ($cotizacion->area_privada ?: 1);
        $precioM2 = $propuesta['precio_oferta_m2'] ?? (int) round(((float) ($propuesta['vr_total'] ?? 0)) / $areaParaM2);
    @endphp
    <table class="line-banner">
        <tr>
            <td>
                <div class="lb-label">L&iacute;nea elegida</div>
                <div class="lb-name">L&iacute;nea {{ strtoupper($propuesta['tipo'] ?? '') }}</div>
            </td>
            <td class="lb-right">
                @if($personalizada ?? false)
                    <div><span class="badge-personalizada">Propuesta personalizada</span></div>
                @endif
                <div class="lb-price">{{ $propuesta['vr_total_formateado'] ?? '$0' }}</div>
                <div class="lb-m2">Precio del m&sup2;: $ {{ number_format((float) $precioM2, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- NOTA ENCHAPES --}}
    <div class="note">
        <strong>Nota importante:</strong> Los trabajos propuestos son a todo costo, excepto el material y sus derivados correspondientes a enchape (cer&aacute;mica, porcelanato, etc.). El cliente selecciona el material en el momento de la visita t&eacute;cnica.
    </div>

    {{-- DESGLOSE DE ACTIVIDADES --}}
    <div class="section-title">Desglose de actividades</div>

    @php
        $grupos = [];
        foreach (($propuesta['detalle'] ?? []) as $item) {
            $categoria = trim((string) ($item['categoria'] ?? '')) ?: 'General';
            if (! isset($grupos[$categoria])) {
                $grupos[$categoria] = ['categoria' => $categoria, 'items' => []];
            }
            $grupos[$categoria]['items'][] = $item;
        }

        $totalActividades = array_sum(array_map(fn ($g) => count($g['items']), $grupos));
        $subtotal = $propuesta['subtotal'] ?? array_sum(array_column($propuesta['detalle'] ?? [], 'vr_total'));
        $esMaestro = ($propuesta['tipo'] ?? '') === 'maestro';
        $total = $propuesta['vr_total'] ?? $subtotal;
    @endphp

    <table class="items">
        <thead>
            <tr>
                <th class="center">No.</th>
                <th>Descripci&oacute;n de la actividad</th>
                <th class="center">UND</th>
                <th class="right">Cantidad</th>
                <th class="right">Vr. unitario</th>
                <th class="right">Vr. total</th>
            </tr>
        </thead>
        <tbody>
            @php $rowNum = 1; @endphp
            @forelse($grupos as $grupo)
                <tr class="cat-row">
                    <td class="cat-num">{{ $loop->iteration }}</td>
                    <td colspan="5" class="cat-name">
                        {{ mb_strtoupper($grupo['categoria'], 'UTF-8') }}
                        <span class="cat-count">&middot; {{ count($grupo['items']) }} {{ count($grupo['items']) === 1 ? 'actividad' : 'actividades' }}</span>
                    </td>
                </tr>
                @foreach($grupo['items'] as $item)
                    @php
                        $cantidad = (float) ($item['cantidad'] ?? 0);
                        $cantidadFmt = rtrim(rtrim(number_format($cantidad, 2, ',', '.'), '0'), ',');
                    @endphp
                    <tr class="{{ $rowNum % 2 === 0 ? 'alt' : '' }}">
                        <td class="num">{{ $rowNum }}</td>
                        <td class="desc">
                            {{ $item['descripcion'] ?? '' }}
                            @if(! empty($item['es_adicional']))
                                <span class="badge-adicional">Adicional</span>
                            @endif
                        </td>
                        <td class="und">{{ $item['unidad'] ?? '' }}</td>
                        <td class="cant">{{ $cantidadFmt }}</td>
                        <td class="vu">$ {{ number_format((float) ($item['valor_unitario'] ?? 0), 0, ',', '.') }}</td>
                        <td class="vt">$ {{ number_format((float) ($item['vr_total'] ?? 0), 0, ',', '.') }}</td>
                    </tr>
                    @php $rowNum++; @endphp
                @endforeach
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:14px; color:#888888;">
                        No hay actividades registradas para esta l&iacute;nea.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- BONO DE BIENVENIDA (solo propuestas estándar) --}}
    @if(! empty($propuesta['bonus_track']))
        <div class="section-title">Bono de bienvenida incluido</div>
        <table class="bonus-table">
            @foreach($propuesta['bonus_track'] as $bono)
                <tr>
                    <td class="bonus-title">
                        {{ $bono['bonus']['titulo'] ?? 'Bono de bienvenida' }}
                        <div class="bonus-note">Incluido en el subtotal de la propuesta</div>
                    </td>
                    <td class="bonus-items">
                        @foreach(($bono['bonus']['items'] ?? [$bono['descripcion'] ?? '']) as $detalleBono)
                            @if($detalleBono)
                                <div>&bull; {{ $detalleBono }}</div>
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- RESUMEN ECONÓMICO --}}
    <table class="totals-wrap">
        <tr>
            <td class="totals-left">
                <strong>Resumen:</strong> {{ $totalActividades }} {{ $totalActividades === 1 ? 'actividad' : 'actividades' }} en {{ count($grupos) }} {{ count($grupos) === 1 ? 'capítulo' : 'capítulos' }}.
                @if($personalizada ?? false)
                    <br><br>Esta cotizaci&oacute;n incluye los ajustes realizados en el editor de actividades. Los valores unitarios y totales corresponden a la propuesta personalizada.
                @endif
            </td>
            <td class="totals-right">
                <table class="totals">
                    <tr>
                        <td class="lbl">Subtotal actividades</td>
                        <td class="val">$ {{ number_format((float) $subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if(! $esMaestro)
                        <tr>
                            <td class="lbl">Administraci&oacute;n (12%)</td>
                            <td class="val">$ {{ number_format((float) ($propuesta['administracion_12pct'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Imprevistos (3%)</td>
                            <td class="val">$ {{ number_format((float) ($propuesta['imprevistos_3pct'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Utilidad (4%)</td>
                            <td class="val">$ {{ number_format((float) ($propuesta['utilidad_4pct'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">IVA sobre utilidad (19%)</td>
                            <td class="val">$ {{ number_format((float) ($propuesta['iva_sobre_u_19pct'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="grand">
                        <td>TOTAL</td>
                        <td class="val">$ {{ number_format((float) $total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- FORMA DE PAGO --}}
    <div class="keep-together">
    <div class="section-title">Forma de pago</div>
    @php
        $pagos = [
            ['cuota' => '45% de anticipo', 'pct' => 45, 'detalle' => 'Para inicio de labores: M.O + materiales obra gris + super board + parcial madera.'],
            ['cuota' => '30% semana No. 3', 'pct' => 30, 'detalle' => 'M.O + materiales madera.'],
            ['cuota' => '20% semana No. 7', 'pct' => 20, 'detalle' => 'M.O + materiales electrodom&eacute;sticos + vidrio.'],
            ['cuota' => '5% contra entrega', 'pct' => 5, 'detalle' => 'Mano de obra final.'],
        ];
    @endphp
    <table class="pago">
        <thead>
            <tr>
                <th>Cuota</th>
                <th>Concepto</th>
                <th class="center">%</th>
                <th class="right">Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagos as $pago)
                <tr>
                    <td class="cuota">{{ $pago['cuota'] }}</td>
                    <td class="concepto">{!! $pago['detalle'] !!}</td>
                    <td class="pct">{{ $pago['pct'] }}%</td>
                    <td class="monto">$ {{ number_format((float) $total * $pago['pct'] / 100, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="pago-total">
                <td colspan="2">Total de la propuesta</td>
                <td class="pct">100%</td>
                <td class="monto">$ {{ number_format((float) $total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    </div>

    {{-- ESPECIFICACIONES, GARANTÍAS Y ENTREGA --}}
    <div class="keep-together">
    <div class="section-title">Condiciones del servicio</div>

    <div class="box">
        <h4>Especificaciones t&eacute;cnicas</h4>
        <ul>
            <li>Los trabajos propuestos son a todo costo, excepto el material y sus derivados correspondientes a enchape.</li>
            <li>Los materiales sobrantes se solicitan a la administraci&oacute;n para su respectivo retiro. Se enlonar&aacute;n y se dejar&aacute;n en el punto de acopio.</li>
        </ul>
    </div>

    <div class="box">
        <h4>Garant&iacute;as &mdash; 6 meses</h4>
        <ul>
            <li>Funcionamiento de carpinter&iacute;a en madera.</li>
            <li>Electrodom&eacute;sticos: se entregan fichas t&eacute;cnicas y de garant&iacute;a, con contacto directo al proveedor.</li>
            <li>No cubre fisuramientos por efecto de asentamientos del edificio.</li>
            <li>Los acabados se entregan con sus respectivas pruebas para garantizar su funcionamiento.</li>
        </ul>
    </div>

    <div class="box">
        <h4>Tiempo de entrega</h4>
        <p><strong>75 d&iacute;as calendario &mdash; 10 semanas.</strong></p>
    </div>
    </div>

    {{-- PIE DE PÁGINA --}}
    <table class="footer">
        <tr>
            <td class="footer-left">
                <div class="vigencia">Vigencia de la cotizaci&oacute;n: 10 d&iacute;as a partir de la fecha</div>
                <div class="contacto">
                    <strong>Contacto:</strong> Ing. Jhon Dom&iacute;nguez C&eacute;spedes &mdash; Representante legal<br>
                    <strong>Tel&eacute;fono:</strong> 316 703 44 47<br>
                    <strong>Correo:</strong> proyectos.escuadrarq@gmail.com<br>
                    <strong>Ubicaci&oacute;n:</strong> Bogot&aacute;, Colombia
                </div>
            </td>
            <td class="footer-right">
                <div class="firma-line"></div>
                <div class="firma-label">Firma autorizada</div>
                <div class="generated">
                    Cotizaci&oacute;n generada el {{ now()->format('d/m/Y') }}<br>
                    Constructora Escuadr Arq S.A.S.<br>
                    NIT. 901.794.009-0
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
