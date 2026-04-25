<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Model;

class StudentsInThisClass extends TableWidget
{
    protected static bool $isDiscovered = false;
    public ?Model $record = null;

    // Daftarkan 'listener' agar widget ini mendengarkan sinyal
    protected $listeners = ['refreshStudentsList' => '$refresh'];

    public function table(Table $table): Table
    {
        return $table
            ->query(Student::query()->where('group_of_class', $this->record?->class_group_name))
            ->columns([
                TextColumn::make('nisn'),
                TextColumn::make('full_name')
                    ->searchable(),
                TextColumn::make('group_of_class')
                
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('removeStudent')
                    ->icon(Heroicon::XCircle)
                    ->hiddenLabel()
                    ->color('danger')
                    ->size('lg')
                    ->tooltip('Remove from this class')
                    ->action(function (Student $removeFromClass){
                        $removeFromClass->update(['group_of_class' => null]);
                        $this->dispatch('refreshStudentsList');
                    })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
