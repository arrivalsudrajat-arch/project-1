<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrewSchedule extends Model
{
    use HasFactory;

    public const STATUS_ON = 'ON';

    public const STATUS_OFF = 'OFF';

    protected $fillable = [
        'user_id',
        'schedule_date',
        'status',
        'shift_number',
        'cycle_week',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
            'shift_number' => 'integer',
            'cycle_week' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
