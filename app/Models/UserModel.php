<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','email','password','status','admin','created_at','updated_at'];

    public function checkLogin($email, $password)
    {
        return $this->where('email', $email)
                    ->where('password', $password)
                    ->first();
    }
}
