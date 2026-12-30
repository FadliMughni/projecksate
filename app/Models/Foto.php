<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto';

    protected $primaryKey = 'nama';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['nama', 'mime', 'isi'];
}
