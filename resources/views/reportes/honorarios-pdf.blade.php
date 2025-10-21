<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .header-info {
            text-align: center;
            margin-bottom: 15px;
            font-size: 9px;
            color: #666;
        }
        .filtros {
            background: #f0f0f0;
            padding: 8px;
            margin-bottom: 10px;
            border-radius: 4px;
            font-size: 9px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background: #4a5568;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
        }
        td {
            padding: 6px 5px;
            border-bottom: 1px solid #ddd;
            font-size: 9px;
        }
        tr:nth-child(even) {
            background: #f8f8f8;
        }
        .text-right {
            text-align: right;
        }
        .totales {
            background: #e8f4f8;
            font-weight: bold;
        }
        .honorarios {
            background: #fff3cd;
            font-weight: bold;
        }
        .saldo {
            background: #f8d7da;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>{{ $titulo }}</h1>
    <div class="header-info">
        Generado el: {{ $fecha }}
    </div>

    @if(isset($filtros))
    <div class="filtros">
        <strong>Filtros aplicados:</strong>
        Cliente: {{ $filtros['cliente'] }} |
        Mes: {{ $filtros['mes'] }} |
        Año: {{ $filtros['anio'] }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                @if($columnas['fecha']) <th>Fecha</th> @endif
                @if($columnas['periodo']) <th>Periodo</th> @endif
                @if($columnas['cliente']) <th>Cliente</th> @endif
                @if($columnas['inmueble']) <th>Inmueble</th> @endif
                @if($columnas['rentaNeta']) <th class="text-right">Renta NETA</th> @endif
                @if($columnas['iva']) <th class="text-right">IVA</th> @endif
                @if($columnas['total']) <th class="text-right">TOTAL</th> @endif
            </tr>
        </thead>
        <tbody>
            @foreach($rentasCobradas as $renta)
            <tr>
                @if($columnas['fecha']) <td>{{ $renta->fecha_movimiento ? $renta->fecha_movimiento->format('d/m/Y') : '-' }}</td> @endif
                @if($columnas['periodo']) <td>{{ $renta->mes_renta }}/{{ $renta->ano_renta }}</td> @endif
                @if($columnas['cliente']) <td>{{ $renta->cliente }}</td> @endif
                @if($columnas['inmueble']) <td>{{ $renta->inmueble ?? '-' }}</td> @endif
                @if($columnas['rentaNeta']) <td class="text-right">${{ number_format($renta->monto_neto ?? 0, 2) }}</td> @endif
                @if($columnas['iva']) <td class="text-right">${{ number_format($renta->monto_iva ?? 0, 2) }}</td> @endif
                @if($columnas['total']) <td class="text-right">${{ number_format($renta->monto ?? 0, 2) }}</td> @endif
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            @php
                $colspanBase = 0;
                $colspanBase += $columnas['fecha'] ? 1 : 0;
                $colspanBase += $columnas['periodo'] ? 1 : 0;
                $colspanBase += $columnas['cliente'] ? 1 : 0;
                $colspanBase += $columnas['inmueble'] ? 1 : 0;

                $colspanMontos = 0;
                $colspanMontos += $columnas['rentaNeta'] ? 1 : 0;
                $colspanMontos += $columnas['iva'] ? 1 : 0;
                $colspanMontos += $columnas['total'] ? 1 : 0;
            @endphp
            <tr class="totales">
                <td colspan="{{ $colspanBase }}" class="text-right"><strong>TOTALES:</strong></td>
                @if($columnas['rentaNeta']) <td class="text-right">${{ number_format($totalNeto, 2) }}</td> @endif
                @if($columnas['iva']) <td class="text-right">${{ number_format($totalIva, 2) }}</td> @endif
                @if($columnas['total']) <td class="text-right">${{ number_format($totalCobrado, 2) }}</td> @endif
            </tr>
            <tr class="honorarios">
                <td colspan="{{ $colspanBase }}" class="text-right"><strong>Honorarios por Administración ({{ $porcentaje }}%):</strong></td>
                <td colspan="{{ $colspanMontos }}" class="text-right">${{ number_format($montoHonorarios, 2) }}</td>
            </tr>
            <tr class="saldo">
                <td colspan="{{ $colspanBase }}" class="text-right"><strong>SALDO POR PAGAR:</strong></td>
                <td colspan="{{ $colspanMontos }}" class="text-right">${{ number_format($saldoPorPagar, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Este documento fue generado automáticamente por el Sistema Auxiliar de Bancos
    </div>
</body>
</html>
