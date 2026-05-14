<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section')
                    ->label('Sección')
                    ->options([
                        'main_banner' => 'Banner Principal',
                        'networks' => 'Redes',
                    ])
                    ->required()
                    ->selectablePlaceholder(false)
                    ->default('main_banner'),
                TextInput::make('order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0)
                    ->required(),
                FileUpload::make('original_image')
                    ->label('Imagen')
                    ->disk('public')
                    ->image()
                    ->required(),
                TextInput::make('link')
                    ->label('Enlace')
                    ->url()
                    ->nullable(),
            ]);
    }
}
