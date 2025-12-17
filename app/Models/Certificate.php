<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $primaryKey = 'certificate_id';

    protected $fillable = [
        'name',
        'age',
        'process_by',
        'civil_status',
        'citizenship',
        'zone',
        'barangay',
        'municipality',
        'province',
        'sex',
        'status',
        'purpose',
        'request_type',
        'zone_clearance',
        'date_released',
    ];
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
