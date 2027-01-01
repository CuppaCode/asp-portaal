<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class AcademyDriverNa extends Model
{
    use Auditable;

    public $table = 'academy_driver_na';

    protected $fillable = [
        'driver_id',
        'field',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
