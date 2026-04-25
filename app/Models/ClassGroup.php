<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable('class_group_name', 'grade', 'code_of_vocation')]
class ClassGroup extends Model
{
    protected $primaryKey = 'class_group_name';
    protected $keyType = 'string';
    public $incrementing = false;

    public function vocation(): BelongsTo
    {
        return $this->belongsTo(Vocation::class, 'code_of_vocation', 'vocation_code');
    }

    public function hasStudent(): HasMany
    {
        return $this->hasMany(Student::class, 'group_of_class', 'class_grou_name');
    }
}
