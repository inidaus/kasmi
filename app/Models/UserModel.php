<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username', 'nama', 'email', 'password_hash', 'role', 'status', 'last_login_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|alpha_dash',
        'nama'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'permit_empty|valid_email|max_length[120]',
        'role'     => 'required|in_list[admin,bendahara]',
        'status'   => 'required|in_list[aktif,nonaktif]',
    ];

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    public function verifyPassword(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);
        if (! $user || $user['status'] !== 'aktif') {
            return null;
        }
        if (! password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }

    public function setPassword(int $id, string $password): bool
    {
        return $this->update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function touchLastLogin(int $id): void
    {
        $this->update($id, ['last_login_at' => date('Y-m-d H:i:s')]);
    }
}
