<?php

namespace App\Filament\Resources\Slides\Pages;

use App\Filament\Resources\Slides\SlideResource;
use App\Models\Slide;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateSlide extends CreateRecord
{
    protected static string $resource = SlideResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $limits = [
            'main_banner' => 4,
            'secondary_banner' => 3,
        ];

        $labels = Slide::SECTION_OPTIONS;

        $count = Slide::where('section', $data['section'])->count();

        if ($count >= $limits[$data['section']]) {
            Notification::make()
                ->title('Límite alcanzado')
                ->body('Ya alcanzaste el límite de imágenes para la sección ' . $labels[$data['section']])
                ->danger()
                ->send();

            $this->halt();
        }

        return $data;
    }
}
