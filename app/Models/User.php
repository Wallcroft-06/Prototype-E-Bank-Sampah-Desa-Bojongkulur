<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
    protected $table='users'; public $timestamps=false;
    protected $fillable=['nama','username','password','role','rt','rw','saldo','poin','no_wa','warna','foto','tema','password_changed_at'];
    protected $hidden=['password','remember_token'];
    public function getAuthPasswordName(): string { return 'password'; }
}
