<?php

namespace App\Filament\App\Widgets;

use App\Models\Reservation;
use Filament\Widgets\ChartWidget;

/**
 * En qué punto está cada reserva: pendiente, confirmada, cancelada o completada.
 */
class ReservasPorEstado extends ChartWidget
{
    protected ?string $heading = 'Reservas por estado';

    protected ?string $description = 'Histórico completo del salón';

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '18rem';

    protected function getData(): array
    {
        $conteo = Reservation::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $etiquetas = ['Pendiente', 'Confirmada', 'Completada', 'Cancelada'];
        $claves = ['pending', 'confirmed', 'completed', 'cancelled'];

        return [
            'datasets' => [[
                'label' => 'Reservas',
                'data' => array_map(fn (string $clave): int => (int) ($conteo[$clave] ?? 0), $claves),
                'backgroundColor' => ['rgba(200, 164, 92, 0.9)', 'rgba(92, 184, 92, 0.9)', 'rgba(120, 120, 120, 0.75)', 'rgba(208, 96, 64, 0.9)'],
                'borderRadius' => 6,
            ]],
            'labels' => $etiquetas,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
