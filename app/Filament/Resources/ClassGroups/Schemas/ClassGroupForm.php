<?php

namespace App\Filament\Resources\ClassGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('class_group_name')
                    ->required(),
                TextInput::make('code_of_vocation')
                    ->required(),
            ]);
    }
}
