<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'id_client',
        'nama_event',
        'kategori_event',
        'target_peserta',
        'tanggal_event',
        'file_tor',
        'status_event',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
            'target_peserta' => 'integer',
        ];
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function progress()
    {
        return $this->hasMany(EventProgress::class, 'id_event');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'id_event');
    }

    public function peserta()
    {
        return $this->hasMany(PesertaEvent::class, 'id_event');
    }

    public function getTotalPesertaAttribute(): int
    {
        return $this->peserta()->count();
    }

    public function getRasioCapaianAttribute(): float
    {
        if ($this->target_peserta === 0) {
            return 0;
        }
        return round(($this->total_peserta / $this->target_peserta) * 100, 2);
    }

    public function getSisaKuotaAttribute(): int
    {
        return max(0, $this->target_peserta - $this->total_peserta);
    }
}
