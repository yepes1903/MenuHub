<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'adress', 'phone', 'role', 'google_id', 'google_email', 'avatar', 'email_verified'];
    protected $useTimestamps = false;

    // Verificar si el email existe
    public function checkEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    // Actualizar contraseña
    public function updatePassword($userId, $password)
    {
        $data = [
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        return $this->update($userId, $data);
    }

    // Obtener usuarios por rol
    public function getUsersByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }

    // Verificar si el usuario es tienda
    public function isTienda($userId)
    {
        $user = $this->find($userId);
        return $user && $user['role'] === 'tienda';
    }

    // Obtener usuario por email y rol
    public function getUserByEmailAndRole($email, $role)
    {
        return $this->where('email', $email)
                    ->where('role', $role)
                    ->first();
    }

    // Buscar usuario por Google ID
    public function getUserByGoogleId($googleId)
    {
        return $this->where('google_id', $googleId)->first();
    }

    // Crear usuario desde Google OAuth
    public function createUserFromGoogle($googleData)
    {
        $data = [
            'username' => $googleData['name'],
            'email' => $googleData['email'],
            'google_id' => $googleData['id'],
            'google_email' => $googleData['email'],
            'avatar' => $googleData['picture'] ?? null,
            'email_verified' => true,
            'role' => 'user',
            'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT) // Password aleatorio
        ];

        return $this->insert($data);
    }

    // Actualizar usuario con datos de Google
    public function updateUserWithGoogle($userId, $googleData)
    {
        $data = [
            'google_id' => $googleData['id'],
            'google_email' => $googleData['email'],
            'avatar' => $googleData['picture'] ?? null,
            'email_verified' => true
        ];

        return $this->update($userId, $data);
    }
}