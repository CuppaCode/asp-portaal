<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class AcademyCatalogTraining extends Model
{
    use Auditable;

    public $table = 'academy_training_catalog';

    protected $fillable = [
        'name',
        'cbr_code',
        'is_code95',
        'hours',
        'is_default',
        'hidden_at',
    ];

    protected $casts = [
        'is_code95' => 'boolean',
        'is_default' => 'boolean',
        'hours' => 'integer',
        'hidden_at' => 'datetime',
    ];

    public function scopeVisible($query)
    {
        return $query->whereNull('hidden_at')->orderBy('name');
    }
}
