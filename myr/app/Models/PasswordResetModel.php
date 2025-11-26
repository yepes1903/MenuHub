<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table = 'password_reset_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'token', 'expiration', 'used'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Guardar token de recuperación
    public function saveResetToken($userId, $token)
    {
        $data = [
            'user_id' => $userId,
            'token' => $token,
            'expiration' => date('Y-m-d H:i:s', strtotime('+1 hour')),
            'used' => 0
        ];
        return $this->insert($data);
    }

    // Verificar token válido
    public function verifyToken($token)
    {
        return $this->where('token', $token)
                   ->where('expiration >', date('Y-m-d H:i:s'))
                   ->where('used', 0)
                   ->first();
    }

    // Marcar token como usado
    public function markTokenAsUsed($tokenId)
    {
        return $this->update($tokenId, ['used' => 1]);
    }

    // Eliminar tokens expirados
    public function cleanupExpiredTokens()
    {
        return $this->where('expiration <', date('Y-m-d H:i:s'))->delete();
    }
}