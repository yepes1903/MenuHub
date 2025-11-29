<?php

namespace App\Controllers;

class Favorites extends BaseController
{
    protected $favoritesModel;
    protected $productModel;

    public function __construct()
    {
        // Solo instanciar los modelos cuando se necesiten
    }

    private function getFavoritesModel()
    {
        if (!$this->favoritesModel) {
            $this->favoritesModel = new \App\Models\FavoritesModel();
        }
        return $this->favoritesModel;
    }

    private function getProductModel()
    {
        if (!$this->productModel) {
            $this->productModel = new \App\Models\ProductModel();
        }
        return $this->productModel;
    }

    /**
     * Añadir producto a favoritos
     */
    public function add()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => 'Método no permitido']);
        }

        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
        }

        $productId = $this->request->getPost('product_id');
        $userId = session()->get('user_id') ?: session()->get('id');

        if (!$productId) {
            return $this->response->setJSON(['success' => false, 'error' => 'ID de producto requerido']);
        }

        // Verificar que el producto existe (simplificado)
        $product = $this->productModel->where('id', $productId)->first();
        if (!$product) {
            return $this->response->setJSON(['success' => false, 'error' => 'Producto no encontrado']);
        }

        $result = $this->favoritesModel->addToFavorites($userId, $productId);
        
        if ($result) {
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Producto añadido a favoritos',
                'action' => 'added'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false, 
                'error' => 'El producto ya está en favoritos'
            ]);
        }
    }

    /**
     * Remover producto de favoritos
     */
    public function remove()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => 'Método no permitido']);
        }

        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
        }

        $productId = $this->request->getPost('product_id');
        $userId = session()->get('user_id') ?: session()->get('id');

        if (!$productId) {
            return $this->response->setJSON(['success' => false, 'error' => 'ID de producto requerido']);
        }

        $result = $this->favoritesModel->removeFromFavorites($userId, $productId);
        
        if ($result) {
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Producto removido de favoritos',
                'action' => 'removed'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false, 
                'error' => 'El producto no estaba en favoritos'
            ]);
        }
    }

    /**
     * Toggle favorito (añadir si no existe, remover si existe)
     */
    public function toggle()
    {
        try {
            log_message('debug', 'Toggle favorito iniciado');
            
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => 'Método no permitido']);
            }

            if (!session()->get('logged_in')) {
                return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
            }

            $productId = $this->request->getPost('product_id');
            $userId = session()->get('user_id') ?: session()->get('id');
            
            log_message('debug', 'Product ID: ' . $productId . ', User ID: ' . $userId);

            if (!$productId) {
                return $this->response->setJSON(['success' => false, 'error' => 'ID de producto requerido']);
            }

            if (!$userId) {
                return $this->response->setJSON(['success' => false, 'error' => 'ID de usuario no encontrado']);
            }

            // Verificar si ya está en favoritos
            $favoritesModel = $this->getFavoritesModel();
            $isFavorite = $favoritesModel->isFavorite($userId, $productId);

            if ($isFavorite) {
                // Remover de favoritos
                $result = $favoritesModel->removeFromFavorites($userId, $productId);
                $action = 'removed';
                $message = 'Producto removido de favoritos';
            } else {
                // Añadir a favoritos
                $result = $favoritesModel->addToFavorites($userId, $productId);
                $action = 'added';
                $message = 'Producto añadido a favoritos';
            }

            if ($result) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => $message,
                    'action' => $action,
                    'is_favorite' => !$isFavorite
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false, 
                    'error' => 'Error al actualizar favoritos'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error en toggle favorito: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'error' => 'Error interno del servidor: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Verificar estado de favorito
     */
    public function check()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => 'Método no permitido']);
        }

        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
        }

        $productId = $this->request->getPost('product_id');
        $userId = session()->get('user_id') ?: session()->get('id');

        if (!$productId) {
            return $this->response->setJSON(['success' => false, 'error' => 'ID de producto requerido']);
        }

        $favoritesModel = $this->getFavoritesModel();
        $isFavorite = $favoritesModel->isFavorite($userId, $productId);

        return $this->response->setJSON([
            'success' => true,
            'is_favorite' => $isFavorite
        ]);
    }

    /**
     * Contar favoritos del usuario
     */
    public function count()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => 'Método no permitido']);
        }

        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
        }

        $userId = session()->get('user_id') ?: session()->get('id');
        $favoritesModel = $this->getFavoritesModel();
        $count = $favoritesModel->countUserFavorites($userId);

        return $this->response->setJSON([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Método de prueba
     */
    public function test()
    {
        try {
            $userId = session()->get('user_id') ?: session()->get('id');
            $favoritesModel = $this->getFavoritesModel();
            $favorites = $favoritesModel->getUserFavorites($userId);
            
            $sessionData = [
                'logged_in' => session()->get('logged_in'),
                'user_id' => session()->get('user_id'),
                'id' => session()->get('id'),
                'resolved_user_id' => $userId,
                'username' => session()->get('username'),
                'favorites_count' => count($favorites),
                'favorites' => $favorites,
                'all_session' => session()->get()
            ];
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Controlador de favoritos funcionando correctamente',
                'timestamp' => date('Y-m-d H:i:s'),
                'session' => $sessionData
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Error en método de prueba: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Obtener favoritos del usuario
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => 'Debes iniciar sesión']);
            }
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id') ?: session()->get('id');
        $favoritesModel = $this->getFavoritesModel();
        $favorites = $favoritesModel->getUserFavorites($userId);

        // Si es una petición AJAX, devolver JSON
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'favorites' => $favorites
            ]);
        }

        // Si no es AJAX, devolver la vista completa
        return view('favorites', [
            'favorites' => $favorites,
            'title' => 'Mis Favoritos'
        ]);
    }
}
