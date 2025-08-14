<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    protected $table = 'table_configuracion';
    protected $fillable = [ 'base_url', 'user', 'password', 'api_key', 'client_secret','tipo' ];

}
