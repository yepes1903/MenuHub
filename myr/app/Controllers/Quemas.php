<?php

namespace App\Controllers;

class Quemas extends BaseController
{
    public function index()
    {
        // Verificar sesión (el filtro ya lo hace, pero es buena práctica)
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Cargar modelos
        $productModel = new \App\Models\ProductModel();
        $tiendaModel = new \App\Models\TiendaModel();
        $favoritesModel = new \App\Models\FavoritesModel();
        
        // Obtener datos de la base de datos
        $products = $productModel->findAll(3); // Mostrar 6 productos destacados
        
        // Obtener tiendas activas
        $tiendas = $tiendaModel->where('estado', 'activo')
            ->findAll(3);

        // Calcular calificación promedio y total de reseñas por tienda
        $reviewModel = new \App\Models\ReviewModel();
        foreach ($tiendas as &$tienda) {
            $stats = $reviewModel->getAverageTiendaRating($tienda['id'] ?? 0) ?? [];
            $tienda['avg_rating'] = isset($stats['average_rating']) ? round((float) $stats['average_rating'], 1) : 0.0;
            $tienda['total_reviews'] = (int) ($stats['total_reviews'] ?? 0);
        }
        unset($tienda);
        
        // Obtener categorías únicas de productos
        $categorias = $productModel->select('categoria')
            ->distinct()
            ->where('categoria IS NOT NULL')
            ->where('categoria !=', '')
            ->findAll();
        
        // Obtener favoritos del usuario si está logueado
        $favoriteIds = [];
        $userId = session()->get('user_id') ?: session()->get('id');
        if ($userId) {
            $favoriteIds = $favoritesModel->getUserFavoriteIds($userId);
        }
        
        return view('quemas', [
            'products' => $products,
            'tiendas' => $tiendas,
            'categorias' => $categorias,
            'favoriteIds' => $favoriteIds
        ]);
    }
}
