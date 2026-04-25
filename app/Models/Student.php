<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('nisn', 'nis', 'full_name', 'group_of_class')]
class Student extends Model
{
    use HasFactory;
    
    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class, 'group_of_class', 'class_group_name');
    }

    
}
