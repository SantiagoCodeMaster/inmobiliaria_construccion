<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización {{ strtoupper($propuesta['tipo'] ?? '') }} - {{ $cotizacion->nombre_proyecto ?? 'Proyecto' }}</title>
    <style>
        @page {
            margin: 14mm 12mm 18mm 12mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11.5px;
            line-height: 1.5;
            color: #242424;
            background: #ffffff;
        }

        table {
            border-collapse: collapse;
        }

        .top-bar {
            height: 6px;
            background: #c9a961;
        }

        /* ================= ENCABEZADO ================= */
        .brand {
            width: 100%;
            background: #1a1a1a;
            color: #ffffff;
        }

        .brand td {
            padding: 15px 18px;
            vertical-align: middle;
        }

        .brand-left {
            width: 68%;
        }

        .brand-name {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.8px;
            color: #d8bd7a;
        }

        .brand-meta {
            font-size: 10px;
            color: #b9b9b9;
            margin-top: 3px;
        }

        .brand-tag {
            font-size: 10.5px;
            color: #ececec;
            margin-top: 6px;
            letter-spacing: 0.3px;
        }

        .brand-right {
            width: 32%;
            text-align: right;
            border-left: 1px solid #3a3a3a;
        }

        .doc-label {
            font-size: 9.5px;
            letter-spacing: 1.5px;
            color: #c9a961;
            text-transform: uppercase;
            font-weight: bold;
        }

        .doc-number {
            font-size: 18px;
            font-weight: bold;
            color: #ffffff;
            margin-top: 1px;
        }

        .doc-date {
            font-size: 10px;
            color: #b9b9b9;
            margin-top: 3px;
        }

        /* ================= DATOS CLIENTE / PROYECTO ================= */
        .info-wrap {
            width: 100%;
            margin-top: 11px;
        }

        .info-wrap > tbody > tr > td {
            vertical-align: top;
        }

        .info-cell {
            width: 48%;
            border: 1px solid #e2ded5;
            background: #faf9f6;
            padding: 9px 11px;
        }

        .info-spacer {
            width: 4%;
        }

        .info-title {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #8a6f3a;
            border-bottom: 1px solid #e2ded5;
            padding-bottom: 4px;
            margin-bottom: 5px;
        }

        .kv {
            width: 100%;
        }

        .kv td {
            font-size: 10.5px;
            padding: 2px 0;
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

        /* ================= LÍNEA Y PRESUPUESTO ================= */
        .line-banner {
            width: 100%;
            margin-top: 11px;
            background: #2a2a2a;
            color: #ffffff;
        }

        .line-banner td {
            padding: 14px 18px;
            vertical-align: middle;
        }

        .lb-label {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c9a961;
        }

        .lb-name {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #ffffff;
            margin-top: 2px;
        }

        .lb-right {
            text-align: right;
            width: 45%;
        }

        .lb-total-label {
            font-size: 9px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #d6d6d6;
        }

        .lb-total {
            font-size: 24px;
            font-weight: bold;
            color: #d8bd7a;
            margin-top: 2px;
            white-space: nowrap;
        }

        /* ================= NOTA ================= */
        .note {
            margin-top: 11px;
            background: #fff8e8;
            border: 1px solid #e6d3a3;
            border-left: 5px solid #c9a961;
            padding: 9px 12px;
            font-size: 10.5px;
            line-height: 1.5;
            color: #5a4a20;
        }

        .note strong {
            color: #3d3113;
        }

        .intro {
            margin-top: 11px;
            font-size: 10.5px;
            line-height: 1.55;
            color: #444444;
        }

        .intro strong {
            color: #1f1f1f;
        }

        /* ================= TÍTULOS DE SECCIÓN ================= */
        .section-title {
            font-size: 12.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #1a1a1a;
            border-bottom: 2px solid #c9a961;
            padding-bottom: 4px;
            margin: 16px 0 7px 0;
            page-break-after: avoid;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        /* ================= ACTIVIDADES ================= */
        .actividades {
            width: 100%;
            margin-top: 4px;
        }

        .actividades thead th {
            background: #2a2a2a;
            color: #e9dcc0;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 6px 8px;
            border: 1px solid #333333;
            text-align: left;
        }

        .actividades tbody td {
            padding: 5px 8px;
            border: 1px solid #e2ded5;
            font-size: 10px;
            vertical-align: top;
        }

        .actividades tbody tr.act-cat td {
            background: #f1ece1;
            color: #8a6f3a;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .actividades .act-bullet {
            width: 4%;
            text-align: center;
            color: #c9a961;
            font-weight: bold;
        }

        .actividades .act-desc {
            width: 96%;
            color: #333333;
            line-height: 1.45;
        }

        .actividades tr {
            page-break-inside: avoid;
        }

        .actividades-empty {
            font-size: 10px;
            color: #777777;
            margin-top: 4px;
        }

        /* ================= FORMA DE PAGO ================= */
        .pago {
            width: 100%;
            page-break-inside: avoid;
        }

        .pago thead th {
            background: #2a2a2a;
            color: #e9dcc0;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 6px 7px;
            border: 1px solid #333333;
            text-align: left;
        }

        .pago thead th.center { text-align: center; }
        .pago thead th.right  { text-align: right; }

        .pago tbody td {
            padding: 6px 7px;
            border: 1px solid #e2ded5;
            font-size: 10.5px;
            vertical-align: top;
        }

        .pago tbody tr:nth-child(even) td {
            background: #faf9f6;
        }

        .pago .cuota {
            width: 21%;
            font-weight: bold;
            color: #1f1f1f;
        }

        .pago .concepto {
            width: 46%;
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
            border-left: 5px solid #c9a961;
            background: #faf9f6;
            padding: 8px 11px;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }

        .box h4 {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1f1f1f;
            margin-bottom: 4px;
        }

        .box ul {
            margin-left: 14px;
        }

        .box li,
        .box p {
            font-size: 10px;
            line-height: 1.55;
            color: #444444;
        }

        /* ================= PIE ================= */
        .footer {
            width: 100%;
            margin-top: 16px;
            border-top: 2px solid #c9a961;
            padding-top: 9px;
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
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 4px 9px;
            border-radius: 3px;
            margin-bottom: 6px;
        }

        .contacto {
            font-size: 10px;
            color: #555555;
            line-height: 1.65;
        }

        .contacto strong {
            color: #1f1f1f;
        }

        .firma-line {
            width: 78%;
            height: 1px;
            background: #8a8a8a;
            margin: 24px 0 5px auto;
        }

        .firma-label {
            font-size: 9px;
            color: #777777;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .generated {
            font-size: 8.5px;
            color: #999999;
            margin-top: 6px;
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

    {{-- LÍNEA Y PRESUPUESTO TOTAL --}}
    @php
        $total = (float) ($propuesta['vr_total'] ?? 0);
        $nombresLinea = [
            'light' => 'LIGHT',
            'elemental' => 'ELEMENTAL',
            'estandar' => 'ESTÁNDAR',
            'experto' => 'EXPERTO',
            'maestro' => 'MAESTRO',
        ];
        $nombreLinea = $nombresLinea[$propuesta['tipo'] ?? ''] ?? strtoupper($propuesta['tipo'] ?? '');
    @endphp
    <table class="line-banner">
        <tr>
            <td>
                <div class="lb-label">L&iacute;nea elegida</div>
                <div class="lb-name">L&iacute;nea {{ $nombreLinea }}</div>
            </td>
            <td class="lb-right">
                <div class="lb-total-label">Presupuesto total</div>
                <div class="lb-total">$ {{ number_format($total, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- NOTA ENCHAPES --}}
    <div class="note">
        <strong>Nota importante:</strong> Los trabajos propuestos son a todo costo, excepto el material y sus derivados correspondientes a enchape (cer&aacute;mica, porcelanato, etc.). El cliente selecciona el material en el momento de la visita t&eacute;cnica.
    </div>

    <div class="intro">
        <strong>Resumen de la propuesta:</strong> El valor total presentado corresponde al presupuesto de la l&iacute;nea seleccionada para el proyecto. A continuaci&oacute;n se detallan las actividades incluidas, las condiciones de pago y las condiciones generales del servicio.
    </div>

    {{-- ACTIVIDADES DE LA LÍNEA (SIN PRECIOS) --}}
    @php
        $actividades = $propuesta['detalle'] ?? [];
        $actividadesPorCategoria = [];
        foreach ($actividades as $actividad) {
            $categoria = $actividad['categoria'] ?? 'General';
            $actividadesPorCategoria[$categoria][] = $actividad;
        }
    @endphp
    <div class="section-title">Actividades incluidas en la l&iacute;nea</div>
    @if(count($actividadesPorCategoria) > 0)
        <table class="actividades">
            <thead>
                <tr>
                    <th colspan="2">Actividad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actividadesPorCategoria as $categoria => $items)
                    <tr class="act-cat">
                        <td colspan="2">{{ $categoria }}</td>
                    </tr>
                    @foreach($items as $item)
                        <tr>
                            <td class="act-bullet">&bull;</td>
                            <td class="act-desc">{{ $item['descripcion'] ?? '' }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @else
        <p class="actividades-empty">Esta l&iacute;nea no tiene actividades registradas.</p>
    @endif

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
                    <td class="monto">$ {{ number_format($total * $pago['pct'] / 100, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="pago-total">
                <td colspan="2">Total de la propuesta</td>
                <td class="pct">100%</td>
                <td class="monto">$ {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    </div>

    {{-- CONDICIONES DEL SERVICIO --}}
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
