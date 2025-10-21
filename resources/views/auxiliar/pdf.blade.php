<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Auxiliar Bancario - {{ $auxiliar['cuenta']->banco->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #1F2937;
        }
        .header h1 {
            font-size: 20px;
            color: #1F2937;
            margin-bottom: 10px;
        }
        .header-info {
            margin-top: 10px;
            font-size: 11px;
        }
        .header-info p {
            margin: 3px 0;
        }
        .summary-boxes {
            display: table;
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        .summary-box {
            display: table-cell;
            width: 25%;
            padding: 10px;
            border: 1px solid #E5E7EB;
            text-align: center;
        }
        .summary-box-label {
            font-size: 9px;
            color: #6B7280;
            text-transform: uppercase;
            font-weight: bold;
        }
        .summary-box-value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
        }
        .summary-box.blue { border-left: 4px solid #3B82F6; }
        .summary-box.purple { border-left: 4px solid #8B5CF6; }
        .summary-box.green { border-left: 4px solid #10B981; }
        .summary-box.red { border-left: 4px solid #EF4444; }
        .summary-box.green .summary-box-value { color: #10B981; }
        .summary-box.red .summary-box-value { color: #EF4444; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        thead {
            background-color: #3B82F6;
            color: white;
        }
        thead th {
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: bold;
        }
        tbody td {
            padding: 6px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 9px;
        }
        tbody tr:nth-child(even) {
            background-color: #F3F4F6;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-cargo {
            background-color: #FEE2E2;
            color: #DC2626;
        }
        .badge-abono {
            background-color: #D1FAE5;
            color: #059669;
        }
        .footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #E5E7EB;
            text-align: center;
            font-size: 8px;
            color: #6B7280;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>AUXILIAR BANCARIO</h1>
        <div class="header-info">
            <p><strong>Banco:</strong> {{ $auxiliar['cuenta']->banco->nombre }}</p>
            <p><strong>Cuenta:</strong> {{ $auxiliar['cuenta']->numero_cuenta }} - {{ $auxiliar['cuenta']->nombre_cuenta }}</p>
            <p><strong>Período:</strong> {{ $fechaDesde ? \Carbon\Carbon::parse($fechaDesde)->format('d/m/Y') : 'Inicio' }} al {{ $fechaHasta ? \Carbon\Carbon::parse($fechaHasta)->format('d/m/Y') : 'Hoy' }}</p>
            <p><strong>Generado:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <div class="summary-boxes">
        <div class="summary-box blue">
            <div class="summary-box-label">Saldo Actual</div>
            <div class="summary-box-value">${{ number_format($auxiliar['cuenta']->saldo_actual, 2) }}</div>
        </div>
        <div class="summary-box purple">
            <div class="summary-box-label">Saldo Inicial</div>
            <div class="summary-box-value">${{ number_format($auxiliar['saldo_inicial'], 2) }}</div>
        </div>
        <div class="summary-box green">
            <div class="summary-box-label">Total Ingresos</div>
            <div class="summary-box-value">+${{ number_format($auxiliar['total_ingresos'], 2) }}</div>
        </div>
        <div class="summary-box red">
            <div class="summary-box-label">Total Egresos</div>
            <div class="summary-box-value">-${{ number_format($auxiliar['total_egresos'], 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Fecha</th>
                <th style="width: 8%;">Tipo</th>
                <th style="width: 32%;">Concepto</th>
                <th style="width: 15%;">Beneficiario</th>
                <th style="width: 11%;" class="text-right">Cargo</th>
                <th style="width: 11%;" class="text-right">Abono</th>
                <th style="width: 13%;" class="text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimientos as $movimiento)
            <tr>
                <td>{{ $movimiento->fecha_movimiento ? $movimiento->fecha_movimiento->format('d/m/Y') : '' }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $movimiento->tipo }}">{{ strtoupper($movimiento->tipo) }}</span>
                </td>
                <td>{{ $movimiento->concepto }}</td>
                <td>{{ $movimiento->beneficiario }}</td>
                <td class="text-right">
                    @if($movimiento->tipo == 'cargo')
                        ${{ number_format($movimiento->monto, 2) }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right">
                    @if($movimiento->tipo == 'abono')
                        ${{ number_format($movimiento->monto, 2) }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right">
                    <strong>${{ number_format($movimiento->saldo_acumulado, 2) }}</strong>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px;">
                    No hay movimientos registrados en el período seleccionado
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión Bancaria</p>
        <p>{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
