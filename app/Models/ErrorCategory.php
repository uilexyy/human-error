<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErrorCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'severity_level',
        'color',
    ];

    public function humanErrors(): HasMany
    {
        return $this->hasMany(HumanError::class, 'error_category_id');
    }
}
