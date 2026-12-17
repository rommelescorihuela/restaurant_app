<?php

namespace App\Filament\Widgets;

use App\Models\Domain;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Salud de la plataforma: cuántos restaurantes hay y cómo van sus suscripciones.
 */
class PlatformStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $activas = Subscription::query()->where('status', 'active')->count();
        $vencidas = Subscription::query()
            ->where('current_period_end', '<', today())
            ->where('status', '!=', 'cancelled')
            ->count();

        return [
            Stat::make('Restaurantes', (string) Restaurant::query()->count())
                ->description('Clientes en la plataforma')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('primary'),

            Stat::make('Suscripciones activas', (string) $activas)
                ->description($vencidas === 0 ? 'Ninguna vencida' : "{$vencidas} vencidas")
                ->descriptionIcon('heroicon-m-credit-card')
                ->color($vencidas > 0 ? 'warning' : 'success'),

            Stat::make('Dominios', (string) Domain::query()->count())
                ->description('Apuntando a la plataforma')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('gray'),

            Stat::make('Usuarios', (string) User::query()->count())
                ->description('Con acceso al sistema')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
