<?php

namespace App\Models\Master;

use App\Models\Setting\Ruangan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit_apd extends Model
{
    use HasFactory;
    protected $table = 'audit_apd';
    protected $guarded = [];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
