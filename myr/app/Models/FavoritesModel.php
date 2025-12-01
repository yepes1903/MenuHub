<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoritesModel extends Model
{
    protected $table = 'favorites';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_id'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Añadir producto a favoritos
     */
    public function addToFavorites($userId, $productId)
    {
        // Verificar si ya existe
        $existing = $this->where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();
        
        if ($existing) {
            return false; // Ya está en favoritos
        }

        return $this->insert([
            'user_id' => $userId,
            'product_id' => $productId
        ]);
    }

    /**
     * Remover producto de favoritos
     */
    public function removeFromFavorites($userId, $productId)
    {
        return $this->where('user_id', $userId)
                   ->where('product_id', $productId)
                   ->delete();
    }

    /**
     * Verificar si un producto está en favoritos
     */
    public function isFavorite($userId, $productId)
    {
        $favorite = $this->where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();
        
        return $favorite !== null;
    }

    /**
     * Obtener todos los favoritos de un usuario con información del producto
     */
    public function getUserFavorites($userId)
    {
        return $this->select('favorites.*, productos.*, tiendas.tienda_nombre')
                   ->join('productos', 'productos.id = favorites.product_id')
                   ->join('tiendas', 'tiendas.id = productos.tienda_id', 'left')
                   ->where('favorites.user_id', $userId)
                   ->orderBy('favorites.created_at', 'DESC')
                   ->findAll();
    }

    /**
     * Obtener IDs de productos favoritos de un usuario
     */
    public function getUserFavoriteIds($userId)
    {
        $favorites = $this->select('product_id')
                         ->where('user_id', $userId)
                         ->findAll();
        
        return array_column($favorites, 'product_id');
    }

    /**
     * Contar favoritos de un usuario
     */
    public function countUserFavorites($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    /**
     * Obtener productos favoritos con paginación
     */
    public function getUserFavoritesPaginated($userId, $perPage = 12, $page = 1)
    {
        return $this->select('favorites.*, productos.*, tiendas.tienda_nombre')
                   ->join('productos', 'productos.id = favorites.product_id')
                   ->join('tiendas', 'tiendas.id = productos.tienda_id', 'left')
                   ->where('favorites.user_id', $userId)
                   ->orderBy('favorites.created_at', 'DESC')
                   ->paginate($perPage, 'default', $page);
    }
}






