<?php

namespace App\Filament\Resources\Slides\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SlidesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('section')
                    ->sortable()
                    ->label('Sección')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'main_banner' => 'Banner Principal',
                        'networks' => 'Redes',
                        default => $state,
                    }),
                ImageColumn::make('original_image')
                    ->label('Imagen')
                    ->disk('public'),
                TextColumn::make('order')
                    ->label('Orden'),
                TextColumn::make('link')
                    ->label('Enlace')
                    ->url(fn ($record) => $record->link)
                    ->openUrlInNewTab()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('section')
                    ->options([
                        'main_banner' => 'Banner Principal',
                        'networks' => 'Redes',
                    ])
                    ->placeholder('Todos')
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
