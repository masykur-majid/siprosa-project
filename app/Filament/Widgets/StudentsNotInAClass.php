<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use App\Models\Student;
use Filament\Actions\Action as ActionsAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Action;

class StudentsNotInAClass extends TableWidget
{
    protected static bool $isDiscovered = false;

    public $record;

    // Daftarkan 'listener' agar widget ini mendengarkan sinyal
    protected $listeners = ['refreshStudentsList' => '$refresh'];
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Student::query()->whereNull('group_of_class'),
            )
            ->columns([
                TextColumn::make('nisn'),
                TextColumn::make('full_name')
                    ->searchable()
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ActionsAction::make('daftarkan')
                    ->hiddenLabel()
                    ->icon(Heroicon::ArrowLeftCircle)
                    ->tooltip('Add to this class')
                    ->size('xl')
                    ->color('success')
                    ->action(function (Student $gotClassGroup){
                        $gotClassGroup->update(['group_of_class' => $this->record->class_group_name]);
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
