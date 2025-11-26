<?php
namespace App\Controllers;

use App\Models\ReviewModel;
use App\Models\ProductModel;
use App\Models\TiendaModel;

class Resenas extends BaseController
{
    protected $reviewModel;
    protected $productModel;
    protected $tiendaModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->productModel = new ProductModel();
        $this->tiendaModel = new TiendaModel();
        helper('form');
    }

    public function index()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Obtener tipo de reseñas a mostrar (por defecto todas)
        $type = $this->request->getGet('type') ?: 'all';
        // Obtener filtro de tienda específica
        $tienda_id = $this->request->getGet('tienda_id');
        
        $reviews = [];
        $featured_reviews = [];
        $stats = [];

        switch ($type) {
            case 'productos':
                $reviews = $this->reviewModel->getProductReviews(10);
                $featured_reviews = $this->reviewModel->getFeaturedReviews(3);
                $stats = [
                    'total' => count($reviews),
                    'average_rating' => $this->calculateAverageRating($reviews)
                ];
                break;
            case 'tiendas':
                $reviews = $this->reviewModel->getTiendaReviews(10);
                $featured_reviews = $this->reviewModel->getFeaturedTiendaReviews(3);
                $stats = [
                    'total' => count($reviews),
                    'average_rating' => $this->calculateAverageRating($reviews)
                ];
                break;
            default: // 'all'
                $reviews = $this->reviewModel->getAllReviews(20);
                $featured_reviews = array_merge(
                    $this->reviewModel->getFeaturedReviews(2),
                    $this->reviewModel->getFeaturedTiendaReviews(2)
                );
                $stats = $this->reviewModel->getReviewStatsByType();
                break;
        }

        // Si se especifica una tienda, filtrar las reseñas
        if ($tienda_id) {
            $reviews = array_filter($reviews, function($review) use ($tienda_id) {
                return isset($review['tienda_id']) && $review['tienda_id'] == $tienda_id;
            });
            // Reindexar el array
            $reviews = array_values($reviews);
        }

        $data = [
            'reviews' => $reviews,
            'featured_reviews' => $featured_reviews,
            'stats' => $stats,
            'current_type' => $type,
            'current_tienda_id' => $tienda_id,
            'products' => $this->productModel->findAll(),
            'tiendas' => $this->tiendaModel->getTiendasActivas()
        ];

        return view('Resenas/resenas', $data);
    }

    public function create()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $review_type = $this->request->getGet('type') ?: 'product';

        $data = [
            'products' => $this->productModel->findAll(),
            'tiendas' => $this->tiendaModel->getTiendasActivas(),
            'review_type' => $review_type,
            'validation' => \Config\Services::validation()
        ];

        return view('Resenas/create_review', $data);
    }

    public function crearProducto()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Reseñar Producto - MenuHub',
            'products' => $this->productModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('Resenas/create_product_review', $data);
    }

    public function crearLocal()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Reseñar Local - MenuHub',
            'stores' => $this->tiendaModel->where('estado', 'activo')->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('Resenas/create_store_review', $data);
    }

    public function store()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$user_id) {
            return redirect()->back()->with('error', 'Error de sesión. Vuelve a iniciar sesión.');
        }

        $review_type = $this->request->getPost('review_type') ?: 'product';
        $product_id = $this->request->getPost('product_id');
        $tienda_id = $this->request->getPost('tienda_id');
        $rating = $this->request->getPost('rating');
        $title = $this->request->getPost('title');
        $comment = $this->request->getPost('comment');

        // Validar campos según el tipo de reseña
        if ($review_type === 'product') {
            if (empty($product_id) || empty($rating) || empty($title) || empty($comment)) {
                return redirect()->back()->with('error', 'Todos los campos son requeridos.');
            }
            
            $existing = $this->reviewModel->where('user_id', $user_id)
                                        ->where('product_id', $product_id)
                                        ->where('review_type', 'product')
                                        ->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Ya has opinado sobre este producto.');
            }
        } else {
            if (empty($tienda_id) || empty($rating) || empty($title) || empty($comment)) {
                return redirect()->back()->with('error', 'Todos los campos son requeridos.');
            }
            
            $existing = $this->reviewModel->where('user_id', $user_id)
                                        ->where('tienda_id', $tienda_id)
                                        ->where('review_type', 'tienda')
                                        ->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Ya has opinado sobre esta tienda.');
            }
        }

        $imageName = null;
        $image = $this->request->getFile('review_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/reviews', $imageName);
        }

        $data = [
            'product_id' => $review_type === 'product' ? $product_id : null,
            'tienda_id' => $review_type === 'tienda' ? $tienda_id : null,
            'user_id' => $user_id,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'image' => $imageName,
            'review_type' => $review_type,
            'status' => 'approved',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $db = \Config\Database::connect();
        try {
            $result = $db->table('reviews')->insert($data);
            if ($result) {
                $message = $review_type === 'product' ? '¡Reseña de producto publicada correctamente!' : '¡Reseña de tienda publicada correctamente!';
                return redirect()->to('/resenas')->with('success', $message);
            } else {
                return redirect()->back()->with('error', 'Error al guardar en la base de datos.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error del sistema. Por favor intenta más tarde.');
        }
    }

    public function guardarProducto()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$user_id) {
            return redirect()->back()->with('error', 'Error de sesión. Vuelve a iniciar sesión.');
        }

        $product_id = $this->request->getPost('product_id');
        $rating = $this->request->getPost('rating');
        $title = $this->request->getPost('title');
        $comment = $this->request->getPost('comment');
        $sabor = $this->request->getPost('sabor');
        $calidad = $this->request->getPost('calidad');
        $presentacion = $this->request->getPost('presentacion');
        $precio_calidad = $this->request->getPost('precio_calidad');

        // Validar campos requeridos
        if (empty($product_id) || empty($rating) || empty($title) || empty($comment)) {
            return redirect()->back()->with('error', 'Todos los campos son requeridos.');
        }

        // Verificar si ya existe una reseña para este producto
        $existing = $this->reviewModel->where('user_id', $user_id)
                                    ->where('product_id', $product_id)
                                    ->where('review_type', 'product')
                                    ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Ya has opinado sobre este producto.');
        }

        // Procesar imagen
        $imageName = null;
        $image = $this->request->getFile('review_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/reviews', $imageName);
        }

        // Crear array de aspectos evaluados
        $aspectos_evaluacion = [
            'sabor' => $sabor,
            'calidad' => $calidad,
            'presentacion' => $presentacion,
            'precio_calidad' => $precio_calidad
        ];

        $data = [
            'product_id' => $product_id,
            'tienda_id' => null,
            'user_id' => $user_id,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'image' => $imageName,
            'review_type' => 'product',
            'aspectos_evaluacion' => json_encode($aspectos_evaluacion),
            'status' => 'approved',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $db = \Config\Database::connect();
        try {
            $result = $db->table('reviews')->insert($data);
            if ($result) {
                return redirect()->to('/resenas')->with('success', '¡Reseña de producto publicada correctamente!');
            } else {
                return redirect()->back()->with('error', 'Error al guardar en la base de datos.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error del sistema. Por favor intenta más tarde.');
        }
    }

    public function guardarLocal()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$user_id) {
            return redirect()->back()->with('error', 'Error de sesión. Vuelve a iniciar sesión.');
        }

        $tienda_id = $this->request->getPost('tienda_id');
        $rating = $this->request->getPost('rating');
        $title = $this->request->getPost('title');
        $comment = $this->request->getPost('comment');
        $sabor = $this->request->getPost('sabor');
        $presentacion = $this->request->getPost('presentacion');
        $temperatura = $this->request->getPost('temperatura');
        $atencion = $this->request->getPost('atencion');
        $tiempo_entrega = $this->request->getPost('tiempo_entrega');
        $limpieza = $this->request->getPost('limpieza');

        // Validar campos requeridos
        if (empty($tienda_id) || empty($rating) || empty($title) || empty($comment)) {
            return redirect()->back()->with('error', 'Todos los campos son requeridos.');
        }

        // Verificar si ya existe una reseña para esta tienda
        $existing = $this->reviewModel->where('user_id', $user_id)
                                    ->where('tienda_id', $tienda_id)
                                    ->where('review_type', 'tienda')
                                    ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Ya has opinado sobre esta tienda.');
        }

        // Procesar imagen
        $imageName = null;
        $image = $this->request->getFile('review_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/reviews', $imageName);
        }

        // Crear array de aspectos evaluados
        $aspectos_evaluacion = [
            'sabor' => $sabor,
            'presentacion' => $presentacion,
            'temperatura' => $temperatura,
            'atencion' => $atencion,
            'tiempo_entrega' => $tiempo_entrega,
            'limpieza' => $limpieza
        ];

        $data = [
            'product_id' => null,
            'tienda_id' => $tienda_id,
            'user_id' => $user_id,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'image' => $imageName,
            'review_type' => 'tienda',
            'aspectos_evaluacion' => json_encode($aspectos_evaluacion),
            'status' => 'approved',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $db = \Config\Database::connect();
        try {
            $result = $db->table('reviews')->insert($data);
            if ($result) {
                return redirect()->to('/resenas')->with('success', '¡Reseña de local publicada correctamente!');
            } else {
                return redirect()->back()->with('error', 'Error al guardar en la base de datos.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error del sistema. Por favor intenta más tarde.');
        }
    }

    public function edit($review_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        $review = $this->reviewModel->getReviewWithUser($review_id);

        if (!$review || !$this->reviewModel->isReviewOwner($review_id, $user_id)) {
            return redirect()->to('/resenas')->with('error', 'Reseña no encontrada o no tienes permisos para editarla.');
        }

        $data = [
            'review' => $review,
            'products' => $this->productModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('Resenas/edit_review', $data);
    }

    public function update($review_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$this->reviewModel->isReviewOwner($review_id, $user_id)) {
            return redirect()->to('/resenas')->with('error', 'No tienes permisos para editar esta reseña.');
        }

        $rules = [
            'rating' => 'required|numeric|greater_than[0]|less_than[6]',
            'title' => 'required|min_length[5]|max_length[255]',
            'comment' => 'required|min_length[10]',
            'review_image' => 'max_size[review_image,1024]|is_image[review_image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $current_review = $this->reviewModel->find($review_id);
        $imageName = $current_review['image'];
        $image = $this->request->getFile('review_image');
        
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/reviews', $imageName);
            if (!empty($current_review['image'])) {
                $old_image_path = ROOTPATH . 'public/uploads/reviews/' . $current_review['image'];
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }
        }

        $data = [
            'rating' => $this->request->getPost('rating'),
            'title' => $this->request->getPost('title'),
            'comment' => $this->request->getPost('comment'),
            'image' => $imageName,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            if ($this->reviewModel->updateReview($review_id, $data)) {
                return redirect()->to('/resenas')->with('success', '¡Reseña actualizada correctamente!');
            } else {
                return redirect()->back()->with('error', 'Error al actualizar la reseña.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function delete($review_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$this->reviewModel->isReviewOwner($review_id, $user_id)) {
            return redirect()->to('/resenas')->with('error', 'No tienes permisos para eliminar esta reseña.');
        }

        try {
            if ($this->reviewModel->deleteReview($review_id)) {
                return redirect()->to('/resenas')->with('success', '¡Reseña eliminada correctamente!');
            } else {
                return redirect()->to('/resenas')->with('error', 'Error al eliminar la reseña.');
            }
        } catch (\Exception $e) {
            return redirect()->to('/resenas')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function confirmDelete($review_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        $review = $this->reviewModel->getReviewWithUser($review_id);

        if (!$review || !$this->reviewModel->isReviewOwner($review_id, $user_id)) {
            return redirect()->to('/resenas')->with('error', 'Reseña no encontrada.');
        }

        $data = ['review' => $review];
        return view('Resenas/confirm_delete', $data);
    }

    public function product($product_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'reviews' => $this->reviewModel->getReviewsByProduct($product_id),
            'product' => $this->productModel->find($product_id)
        ];

        return view('Resenas/product_reviews', $data);
    }

    public function myReviews()
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        $data = [
            'reviews' => $this->reviewModel->getReviewsByUser($user_id)
        ];

        return view('Resenas/my_reviews', $data);
    }

    private function calculateAverageRating($reviews)
    {
        if (empty($reviews)) return 0;
        $total = 0;
        foreach ($reviews as $review) {
            $total += $review['rating'];
        }
        return round($total / count($reviews), 2);
    }

    private function getFeaturedReviews()
    {
        return $this->reviewModel->getFeaturedReviews(3);
    }

    // Métodos específicos para reseñas de tiendas
    public function tienda($tienda_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $tienda = $this->tiendaModel->find($tienda_id);
        if (!$tienda) {
            return redirect()->to('/resenas')->with('error', 'Tienda no encontrada.');
        }

        // Obtener reseñas de la tienda específica
        $reviews = $this->reviewModel->getReviewsByTienda($tienda_id, 20);
        
        // Calcular estadísticas de la tienda
        $stats = [
            'total' => count($reviews),
            'average_rating' => $this->calculateAverageRating($reviews)
        ];

        $data = [
            'reviews' => $reviews,
            'featured_reviews' => [],
            'stats' => $stats,
            'current_type' => 'tiendas',
            'current_tienda_id' => $tienda_id,
            'tienda' => $tienda,
            'products' => $this->productModel->findAll(),
            'tiendas' => $this->tiendaModel->getTiendasActivas()
        ];

        return view('Resenas/resenas', $data);
    }

    public function createTiendaReview($tienda_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $tienda = $this->tiendaModel->find($tienda_id);
        if (!$tienda) {
            return redirect()->to('/resenas')->with('error', 'Tienda no encontrada.');
        }

        $user_id = session()->get('id');
        if (!$this->reviewModel->userCanReviewTienda($user_id, $tienda_id)) {
            return redirect()->to('/resenas')->with('error', 'Ya has opinado sobre esta tienda.');
        }

        $data = [
            'tienda' => $tienda,
            'review_type' => 'tienda',
            'validation' => \Config\Services::validation()
        ];

        return view('Resenas/create_tienda_review', $data);
    }

    public function storeTiendaReview($tienda_id)
    {
        if (!session()->get('logged_in') && !session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        if (!$user_id) {
            return redirect()->back()->with('error', 'Error de sesión. Vuelve a iniciar sesión.');
        }

        $tienda = $this->tiendaModel->find($tienda_id);
        if (!$tienda) {
            return redirect()->to('/resenas')->with('error', 'Tienda no encontrada.');
        }

        if (!$this->reviewModel->userCanReviewTienda($user_id, $tienda_id)) {
            return redirect()->to('/resenas')->with('error', 'Ya has opinado sobre esta tienda.');
        }

        $rating = $this->request->getPost('rating');
        $title = $this->request->getPost('title');
        $comment = $this->request->getPost('comment');
        
        // Campos específicos de evaluación de locales
        $aspectos = [
            'sabor' => $this->request->getPost('sabor'),
            'presentacion' => $this->request->getPost('presentacion'),
            'temperatura' => $this->request->getPost('temperatura'),
            'atencion' => $this->request->getPost('atencion'),
            'velocidad' => $this->request->getPost('velocidad'),
            'amabilidad' => $this->request->getPost('amabilidad'),
            'limpieza' => $this->request->getPost('limpieza'),
            'decoracion' => $this->request->getPost('decoracion'),
            'comodidad' => $this->request->getPost('comodidad'),
            'precios' => $this->request->getPost('precios'),
            'cantidad' => $this->request->getPost('cantidad'),
            'valor' => $this->request->getPost('valor')
        ];
        
        $destacados = $this->request->getPost('destacados') ?: [];

        if (empty($rating) || empty($title) || empty($comment)) {
            return redirect()->back()->with('error', 'Los campos básicos son requeridos.');
        }

        $imageName = null;
        $image = $this->request->getFile('review_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/reviews', $imageName);
        }

        $data = [
            'tienda_id' => $tienda_id,
            'user_id' => $user_id,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'image' => $imageName,
            'review_type' => 'tienda',
            'status' => 'approved',
            'aspectos_evaluacion' => json_encode($aspectos),
            'destacados' => json_encode($destacados),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $db = \Config\Database::connect();
        try {
            $result = $db->table('reviews')->insert($data);
            if ($result) {
                return redirect()->to('/resenas/tienda/' . $tienda_id)->with('success', '¡Reseña de tienda publicada correctamente!');
            } else {
                return redirect()->back()->with('error', 'Error al guardar en la base de datos.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error del sistema. Por favor intenta más tarde.');
        }
    }

}