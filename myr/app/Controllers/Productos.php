<?php
namespace App\Controllers;

class Productos extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $productModel = new \App\Models\ProductModel();
        $tiendaModel = new \App\Models\TiendaModel();
        $favoritesModel = new \App\Models\FavoritesModel();
        
        $category = $this->request->getGet('categoria');
        $tienda = $this->request->getGet('tienda');
        $busqueda = $this->request->getGet('buscar');
        
        // Obtener productos con filtros y búsqueda
        if (!empty($busqueda)) {
            // Si hay término de búsqueda, usar el método de búsqueda
            $products = $productModel->buscarProductos($busqueda, $category, $tienda);
        } else {
            // Si no hay búsqueda, usar los filtros normales
            if ($tienda) {
                $products = $productModel->findByCategoryAndTienda($category, $tienda);
            } else {
                $products = $productModel->findByCategory($category);
            }
        }

        // Enriquecer productos con nombre de tienda
        $tiendaNamesById = [];
        if (!empty($products)) {
            $tiendaIds = array_values(array_unique(array_filter(array_map(function($p){ return $p['tienda_id'] ?? null; }, $products))));
            if (!empty($tiendaIds)) {
                // Cargar tiendas en un solo paso
                $tiendasInfo = $tiendaModel->whereIn('id', $tiendaIds)->findAll();
                foreach ($tiendasInfo as $t) {
                    $tiendaNamesById[$t['id']] = $t['tienda_nombre'] ?? '';
                }
            }
            // Añadir nombre de tienda al arreglo de productos
            foreach ($products as &$p) {
                $p['tienda_nombre'] = $tiendaNamesById[$p['tienda_id']] ?? 'Tienda desconocida';
            }
            unset($p);
        }
        
        $categoriesRows = $productModel->getDistinctCategories();
        $categories = array_values(array_filter(array_map(function($row){ return $row['categoria'] ?? null; }, $categoriesRows)));
        
        // Obtener tiendas con productos para el filtro
        $tiendasConProductos = $productModel->getTiendasConProductos();
        $tiendas = [];
        foreach ($tiendasConProductos as $tiendaData) {
            $tiendaInfo = $tiendaModel->find($tiendaData['tienda_id']);
            if ($tiendaInfo) {
                $tiendas[] = [
                    'id' => $tiendaInfo['id'],
                    'nombre' => $tiendaInfo['tienda_nombre'],
                    'total_productos' => $tiendaData['total_productos']
                ];
            }
        }
        
        // Obtener IDs de productos favoritos del usuario
        $userId = session()->get('user_id');
        $favoriteIds = $favoritesModel->getUserFavoriteIds($userId);
    
        return view('productos', [
            'products' => $products,
            'categories' => $categories,
            'tiendas' => $tiendas,
            'selectedCategory' => $category ?: 'Todos',
            'selectedTienda' => $tienda ?: 'Todas',
            'terminoBusqueda' => $busqueda,
            'favoriteIds' => $favoriteIds
        ]);
    }
}