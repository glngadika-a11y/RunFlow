<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProfile extends Model
{
    use HasFactory;

    protected $table = 'client_profiles';

    protected $fillable = [
        'user_id',
        'nama_instansi',
        'no_hp',
        'alamat',
        'nama_pic',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
