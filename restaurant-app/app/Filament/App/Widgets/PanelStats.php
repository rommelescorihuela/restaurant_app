<?php

namespace App\Filament\App\Widgets;

use App\Models\Customer;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\Table;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Pulso del salón: reservas por confirmar, mesas disponibles y carta viva.
 */
class PanelStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $porConfirmar = Reservation::query()->where('status', 'pending')->count();
        $mesasActivas = Table::query()->where('is_active', true)->count();

        return [
            Stat::make('Reservas por confirmar', (string) $porConfirmar)
                ->description('Esperan respuesta del salón')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($porConfirmar > 0 ? 'warning' : 'success'),

            Stat::make('Mesas activas', (string) $mesasActivas)
                ->description('Disponibles para servicio')
                ->descriptionIcon('heroicon-m-table-cells')
                ->color('primary'),

            Stat::make('Platos en carta', (string) Dish::query()->count())
                ->description('Publicados en el menú')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('info'),

            Stat::make('Clientes', (string) Customer::query()->count())
                ->description('Con reserva registrada')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('gray'),
        ];
    }
}
