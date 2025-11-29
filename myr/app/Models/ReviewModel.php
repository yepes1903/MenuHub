<?php
namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'tienda_id', 'user_id', 'order_id', 'rating', 'title', 'comment', 'image', 'status', 'review_type', 'aspectos_evaluacion', 'destacados', 'created_at', 'updated_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
    
    protected $validationRules = [
        'product_id' => 'required|numeric',
        'user_id' => 'required|numeric',
        'rating' => 'required|numeric|greater_than[0]|less_than[6]',
        'title' => 'required|min_length[5]|max_length[255]',
        'comment' => 'required|min_length[10]'
    ];

    public function getProductReviews($limit = 10, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email, p.nombre as product_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('productos p', 'p.id = r.product_id', 'left');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function getReviewsByProduct($product_id, $limit = 10, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->where('r.product_id', $product_id);
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function getFeaturedReviews($limit = 3)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, p.nombre as product_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('productos p', 'p.id = r.product_id', 'left');
        $builder->orderBy('r.rating', 'DESC');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    public function getReviewsByUser($user_id, $limit = 10, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, p.nombre as product_name, p.imagen as product_image');
        $builder->join('productos p', 'p.id = r.product_id', 'left');
        $builder->where('r.user_id', $user_id);
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function userCanReview($user_id, $product_id)
    {
        return $this->where('user_id', $user_id)
                   ->where('product_id', $product_id)
                   ->countAllResults() == 0;
    }

    public function getAverageRating($product_id)
    {
        $builder = $this->db->table('reviews');
        $builder->selectAvg('rating', 'average_rating');
        $builder->selectCount('id', 'total_reviews');
        $builder->where('product_id', $product_id);
        
        return $builder->get()->getRowArray();
    }

    public function getReviewStats()
    {
        $builder = $this->db->table('reviews');
        $total = $builder->countAllResults();
        $builder->selectAvg('rating', 'global_average');
        $average = $builder->get()->getRow()->global_average;

        return [
            'total' => $total,
            'average_rating' => round($average, 2)
        ];
    }

    public function getReviewWithUser($review_id)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email, p.nombre as product_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('productos p', 'p.id = r.product_id', 'left');
        $builder->where('r.id', $review_id);
        
        return $builder->get()->getRowArray();
    }

    public function isReviewOwner($review_id, $user_id)
    {
        return $this->where('id', $review_id)
                   ->where('user_id', $user_id)
                   ->countAllResults() > 0;
    }

    public function updateReview($review_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($review_id, $data);
    }

    public function deleteReview($review_id)
    {
        $review = $this->find($review_id);
        if ($review && !empty($review['image'])) {
            $image_path = ROOTPATH . 'public/uploads/reviews/' . $review['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        return $this->delete($review_id);
    }

    // Métodos para reseñas de tiendas
    public function getTiendaReviews($limit = 10, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email, t.tienda_nombre as tienda_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('tiendas t', 't.id = r.tienda_id', 'left');
        $builder->where('r.review_type', 'tienda');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function getReviewsByTienda($tienda_id, $limit = 10, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->where('r.tienda_id', $tienda_id);
        $builder->where('r.review_type', 'tienda');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function getFeaturedTiendaReviews($limit = 3)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, t.tienda_nombre as tienda_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('tiendas t', 't.id = r.tienda_id', 'left');
        $builder->where('r.review_type', 'tienda');
        $builder->orderBy('r.rating', 'DESC');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    public function getAverageTiendaRating($tienda_id)
    {
        $builder = $this->db->table('reviews');
        $builder->selectAvg('rating', 'average_rating');
        $builder->selectCount('id', 'total_reviews');
        $builder->where('tienda_id', $tienda_id);
        $builder->where('review_type', 'tienda');
        
        return $builder->get()->getRowArray();
    }

    public function userCanReviewTienda($user_id, $tienda_id)
    {
        return $this->where('user_id', $user_id)
                   ->where('tienda_id', $tienda_id)
                   ->where('review_type', 'tienda')
                   ->countAllResults() == 0;
    }

    public function getAllReviews($limit = 20, $offset = 0)
    {
        $builder = $this->db->table('reviews r');
        $builder->select('r.*, u.username, u.email, p.nombre as product_name, t.tienda_nombre as tienda_name');
        $builder->join('users u', 'u.id = r.user_id', 'left');
        $builder->join('productos p', 'p.id = r.product_id', 'left');
        $builder->join('tiendas t', 't.id = r.tienda_id', 'left');
        $builder->orderBy('r.created_at', 'DESC');
        $builder->limit($limit, $offset);
        
        return $builder->get()->getResultArray();
    }

    public function getReviewStatsByType()
    {
        // Estadísticas de productos
        $productStats = $this->db->table('reviews')
            ->select('COUNT(*) as total, AVG(rating) as average')
            ->where('review_type', 'product')
            ->get()->getRowArray();

        // Estadísticas de tiendas
        $tiendaStats = $this->db->table('reviews')
            ->select('COUNT(*) as total, AVG(rating) as average')
            ->where('review_type', 'tienda')
            ->get()->getRowArray();

        return [
            'productos' => [
                'total' => $productStats['total'] ?? 0,
                'average_rating' => round($productStats['average'] ?? 0, 2)
            ],
            'tiendas' => [
                'total' => $tiendaStats['total'] ?? 0,
                'average_rating' => round($tiendaStats['average'] ?? 0, 2)
            ]
        ];
    }
}