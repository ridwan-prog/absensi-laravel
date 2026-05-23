<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Operator extends Authenticatable
{
    use Notifiable;

    protected $table = 'operator';


    protected $primaryKey = 'operator_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'is_active',
        'foto'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    public function getAuthIdentifierName()
    {
        return 'operator_id';
    }
}