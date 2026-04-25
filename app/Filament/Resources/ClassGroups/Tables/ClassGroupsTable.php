<?php

namespace App\Filament\Resources\ClassGroups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClassGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('class_group_name')
                    ->searchable(),
                TextColumn::make('code_of_vocation')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->icon(Heroicon::UserGroup)
                    ->hiddenLabel()
                    ->tooltip('Manage Students in this Class')
                    ->color('success')
                    ->size('lg'),
                EditAction::make()
                    ->hiddenLabel()
                    ->tooltip('Change Class Name')
                    ->color('primary')
                    ->size('lg'),
                DeleteAction::make()
                    ->hiddenLabel()
                    ->tooltip('Delete this Class')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
