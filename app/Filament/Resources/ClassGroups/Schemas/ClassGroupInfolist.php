<?php

namespace App\Filament\Resources\ClassGroups\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;

class ClassGroupInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('class_group_name')
                    ->badge()
                    ->color('info')
                    ->icon(Heroicon::UserGroup)
                    ->size('lg')
                    ->weight(FontWeight::ExtraBold)
            ]);
    }
}
