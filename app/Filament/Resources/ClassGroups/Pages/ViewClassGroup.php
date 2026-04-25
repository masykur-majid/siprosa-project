<?php

namespace App\Filament\Resources\ClassGroups\Pages;

use App\Filament\Resources\ClassGroups\ClassGroupResource;
use App\Filament\Widgets\StudentsInThisClass;
use App\Filament\Widgets\StudentsNotInAClass;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClassGroup extends ViewRecord
{
    protected static string $resource = ClassGroupResource::class;
    protected static ?string $title = 'Student Management';


    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Change Class Name')
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            StudentsInThisClass::class,
            StudentsNotInAClass::class,
        ];
    }

    public function getWidgetData(): array
    {
        return [
            'record' => $this->record,
        ];
    }
}