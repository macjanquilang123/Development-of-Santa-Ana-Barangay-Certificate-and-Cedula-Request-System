<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cedula extends Model
{
    use HasFactory;

    protected $primaryKey = 'cedula_id';

    protected $fillable = [
        'name',
        'address',
        'process_by',
        'contact_number',
        'icr_number',
        'sex',
        'citizenship',
        'civil_status',
        'profession',
        'height',
        'weight',
        'birth_place',
        'birth_date',
        'date_released',
        'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
