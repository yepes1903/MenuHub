<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\TiendaModel;

class GoogleAuthService
{
    protected UserModel $userModel;
    protected TiendaModel $tiendaModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->tiendaModel = new TiendaModel();
    }

    /**
     * Procesa la autenticación según el tipo solicitado (user|tienda)
     */
    public function authenticateWithGoogle(array $googleData, string $userType = 'user')
    {
        return $userType === 'user'
            ? $this->authenticateUser($googleData)
            : $this->authenticateTienda($googleData);
    }

    private function authenticateUser(array $googleData)
    {
        $existingByGoogle = $this->userModel->getUserByGoogleId($googleData['id']);
        if ($existingByGoogle) {
            return $existingByGoogle;
        }

        $existingByEmail = $this->userModel->checkEmail($googleData['email']);
        if ($existingByEmail) {
            $this->userModel->updateUserWithGoogle($existingByEmail['id'], $googleData);
            return $this->userModel->find($existingByEmail['id']);
        }

        $newId = $this->userModel->createUserFromGoogle($googleData);
        return $this->userModel->find($newId);
    }

    private function authenticateTienda(array $googleData)
    {
        $existingByGoogle = $this->tiendaModel->getTiendaByGoogleId($googleData['id']);
        if ($existingByGoogle) {
            return $existingByGoogle;
        }

        $existingByEmail = $this->tiendaModel->getTiendaByEmail($googleData['email']);
        if ($existingByEmail) {
            $this->tiendaModel->updateTiendaWithGoogle($existingByEmail['id'], $googleData);
            return $this->tiendaModel->find($existingByEmail['id']);
        }

        $newId = $this->tiendaModel->createTiendaFromGoogle($googleData);
        return $this->tiendaModel->find($newId);
    }

    /**
     * Decodifica y valida el ID token de Google sin librerías externas.
     * Valida: estructura JWT, iss, exp y aud.
     */
    public function getGoogleUserData(string $token)
    {
        try {
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                log_message('error', 'Token JWT inválido: formato incorrecto');
                return false;
            }

            $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
            if (!$payload) {
                log_message('error', 'No se pudo decodificar el payload del token');
                return false;
            }

            if (($payload['iss'] ?? '') !== 'https://accounts.google.com') {
                log_message('error', 'Token no es de Google');
                return false;
            }

            if (isset($payload['exp']) && $payload['exp'] < time()) {
                log_message('error', 'Token expirado');
                return false;
            }

            $clientId = getenv('GOOGLE_CLIENT_ID') ?: '119987451417-32kkct7vammmojc3uakajasnm084bffj.apps.googleusercontent.com';
            if (isset($payload['aud']) && $payload['aud'] !== $clientId) {
                log_message('error', 'Client ID no coincide');
                return false;
            }

            return [
                'id' => $payload['sub'] ?? null,
                'name' => $payload['name'] ?? ($payload['email'] ?? 'Usuario Google'),
                'email' => $payload['email'] ?? null,
                'picture' => $payload['picture'] ?? null,
                'email_verified' => $payload['email_verified'] ?? false,
            ];
        } catch (\Throwable $e) {
            log_message('error', 'Error procesando token de Google: ' . $e->getMessage());
            return false;
        }
    }
}


