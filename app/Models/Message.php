<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'id_event',
        'id_pengirim',
        'isi_pesan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'id_pengirim');
    }
}
