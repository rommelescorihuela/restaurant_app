<?php

namespace App\Filament\App\Widgets;

use App\Models\Reservation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * La libreta del salón: quién viene, cuándo y para cuántos.
 */
class UltimasReservas extends TableWidget
{
    protected static ?string $heading = 'Últimas reservas';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Reservation::query()->with(['customer', 'table'])->latest('reservation_date'))
            ->columns([
                TextColumn::make('reservation_date')
                    ->label('Fecha')
                    ->dateTime('d/m/Y · H:i')
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('guest_count')
                    ->label('Personas')
                    ->alignEnd(),
                TextColumn::make('table.number')
                    ->label('Mesa')
                    ->alignEnd()
                    ->placeholder('Sin asignar'),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pendiente',
                        'confirmed' => 'Confirmada',
                        'completed' => 'Completada',
                        'cancelled' => 'Cancelada',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->paginated([5])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Sin reservas registradas');
    }
}
