<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventProgress extends Model
{
    use HasFactory;

    protected $table = 'event_progress';

    protected $fillable = [
        'id_event',
        'nama_tahapan',
        'status_tahapan',
        'catatan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }
}
