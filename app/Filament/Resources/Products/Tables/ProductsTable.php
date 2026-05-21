<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagen')
                    ->label('Principal')
                    ->disk('public'),
                TextColumn::make('nombre')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('unidad')
                    ->label('Contenido por caja'),

                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->toggleable(isToggledHiddenByDefault: true),                
                TextColumn::make('tipo')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('categoria')
                    ->sortable()
                    ->label('Categoría')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('subcategoria')
                    ->sortable()
                    ->label('Subcategoría')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('peso_pieza')
                    ->label('Peso por pieza')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('peso_caja')
                    ->label('Peso por caja')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('temperatura')
                    ->label('Temperatura de conservación')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('temperatura_transp')
                    ->label('Temperatura de transportación')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Creado en')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizado en')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('categoria')
                    ->options([
                        'pollo' => 'Pollo',
                        'huevo' => 'Huevo',
                    ])
                    ->placeholder('Todas')
            ])
            ->recordActions([
                // ViewAction::make(),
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
