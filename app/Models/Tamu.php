<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';
    protected $fillable =['namatamu', 'nomorkamar', 'checkin', 'checkout', 'statuspembayaran'];
}
