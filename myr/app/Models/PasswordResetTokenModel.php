<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetTokenModel extends Model
{
    protected $table = 'password_reset_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'token', 'user_type', 'expires_at', 'used', 'created_at'];
    protected $useTimestamps = false;

    /**
     * Crear un token de recuperación de contraseña
     */
    public function createResetToken($email, $userType = 'user')
    {
        // Eliminar tokens existentes para este email
        $this->where('email', $email)->delete();

        // Generar token único
        $token = bin2hex(random_bytes(32));
        
        // Token expira en 1 hora
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $data = [
            'email' => $email,
            'token' => $token,
            'user_type' => $userType,
            'expires_at' => $expiresAt,
            'used' => false,
            'created_at' => date('Y-m-d H:i:s')
        ];

        return $this->insert($data) ? $token : false;
    }

    /**
     * Validar un token de recuperación
     */
    public function validateToken($token, $email)
    {
        $tokenData = $this->where('token', $token)
                         ->where('email', $email)
                         ->where('used', false)
                         ->where('expires_at >', date('Y-m-d H:i:s'))
                         ->first();

        return $tokenData ? $tokenData : false;
    }

    /**
     * Marcar token como usado
     */
    public function markTokenAsUsed($token)
    {
        return $this->where('token', $token)->set('used', true)->update();
    }

    /**
     * Limpiar tokens expirados
     */
    public function cleanExpiredTokens()
    {
        return $this->where('expires_at <', date('Y-m-d H:i:s'))->delete();
    }

    /**
     * Obtener información del token
     */
    public function getTokenInfo($token)
    {
        return $this->where('token', $token)->first();
    }
}

