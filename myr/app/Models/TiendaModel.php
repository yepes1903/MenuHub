<?php

namespace App\Models;

use CodeIgniter\Model;

class TiendaModel extends Model
{
    protected $table = 'tiendas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tienda_nombre', 
        'propietario_nombre', 
        'email', 
        'password', 
        'direccion', 
        'telefono', 
        'categoria', 
        'horario', 
        'role',
        'google_id',
        'google_email',
        'avatar',
        'email_verified', 
        'estado'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Verificar si el email existe
    public function checkEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    // Crear nueva tienda
    public function createTienda($data)
    {
        // Hash de la contraseña
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        // Establecer rol por defecto
        $data['role'] = 'tienda';
        $data['estado'] = 'pendiente';
        
        return $this->insert($data);
    }

    // Actualizar contraseña
    public function updatePassword($tiendaId, $password)
    {
        $data = [
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        return $this->update($tiendaId, $data);
    }

    // Obtener tienda por email
    public function getTiendaByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    // Obtener tienda por ID
    public function getTiendaById($id)
    {
        return $this->find($id);
    }

    // Obtener todas las tiendas activas
    public function getTiendasActivas()
    {
        return $this->where('estado', 'activo')->findAll();
    }

    // Obtener tiendas pendientes de aprobación
    public function getTiendasPendientes()
    {
        return $this->where('estado', 'pendiente')->findAll();
    }

    // Cambiar estado de la tienda
    public function cambiarEstado($tiendaId, $estado)
    {
        $data = ['estado' => $estado];
        return $this->update($tiendaId, $data);
    }

    // Validar credenciales de tienda
    public function validateCredentials($email, $password)
    {
        $tienda = $this->getTiendaByEmail($email);
        
        if ($tienda && password_verify($password, $tienda['password'])) {
            return $tienda;
        }
        
        return false;
    }

    // Buscar tiendas por categoría
    public function getTiendasByCategoria($categoria)
    {
        return $this->where('categoria', $categoria)
                    ->where('estado', 'activo')
                    ->findAll();
    }

    // Buscar tiendas por nombre
    public function searchTiendas($searchTerm)
    {
        return $this->like('tienda_nombre', $searchTerm)
                    ->orLike('categoria', $searchTerm)
                    ->where('estado', 'activo')
                    ->findAll();
    }

    // Buscar tienda por Google ID
    public function getTiendaByGoogleId($googleId)
    {
        return $this->where('google_id', $googleId)->first();
    }

    // Crear tienda desde Google OAuth
    public function createTiendaFromGoogle($googleData)
    {
        $data = [
            'tienda_nombre' => $googleData['name'] . ' Store',
            'propietario_nombre' => $googleData['name'],
            'email' => $googleData['email'],
            'google_id' => $googleData['id'],
            'google_email' => $googleData['email'],
            'avatar' => $googleData['picture'] ?? null,
            'email_verified' => true,
            'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
            'direccion' => 'Por definir',
            'telefono' => 'Por definir',
            'categoria' => 'General',
            'horario' => 'Lunes a Viernes 8:00-18:00',
            'estado' => 'pendiente'
        ];

        return $this->insert($data);
    }

    // Actualizar tienda con datos de Google
    public function updateTiendaWithGoogle($tiendaId, $googleData)
    {
        $data = [
            'google_id' => $googleData['id'],
            'google_email' => $googleData['email'],
            'avatar' => $googleData['picture'] ?? null,
            'email_verified' => true
        ];

        return $this->update($tiendaId, $data);
    }
}

