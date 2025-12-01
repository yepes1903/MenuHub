<?php
namespace App\Models;

use CodeIgniter\Model;

class CarritoModel extends Model
{
    protected $table = 'carrito';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario_id', 'producto_id', 'cantidad', 'fecha_agregado'];
    protected $returnType = 'array';
    
    public function getCarritoUsuario($usuario_id)
    {
        return $this->select('carrito.*, productos.nombre, productos.precio, productos.imagen, productos.categoria')
                   ->join('productos', 'productos.id = carrito.producto_id')
                   ->where('usuario_id', $usuario_id)
                   ->findAll();
    }
    
    public function getTotalCarrito($usuario_id)
    {
        $result = $this->db->query("
            SELECT SUM(productos.precio * carrito.cantidad) as total
            FROM carrito
            JOIN productos ON productos.id = carrito.producto_id
            WHERE carrito.usuario_id = ?
        ", [$usuario_id])->getRowArray();
        
        return $result['total'] ?? 0;
    }

    public function contarItems($usuario_id)
    {
        return $this->where('usuario_id', $usuario_id)->countAllResults();
    }

    /**
     * Obtener carritos con información de usuarios para el panel de admin
     */
    public function getCarritosConUsuarios($limit = null)
    {
        $builder = $this->db->table('carrito c');
        $builder->select('c.*, u.username, u.email, u.phone as user_phone, p.nombre as producto_nombre, p.precio, p.imagen');
        $builder->join('users u', 'u.id = c.usuario_id', 'left');
        $builder->join('productos p', 'p.id = c.producto_id', 'left');
        $builder->orderBy('c.fecha_agregado', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Obtener carritos agrupados por usuario para el panel de admin
     */
    public function getCarritosAgrupadosPorUsuario($limit = null)
    {
        $builder = $this->db->table('carrito c');
        $builder->select('c.usuario_id, u.username, u.email, u.phone as user_phone, COUNT(c.id) as total_items, SUM(p.precio * c.cantidad) as total_carrito, MAX(c.fecha_agregado) as ultima_actividad');
        $builder->join('users u', 'u.id = c.usuario_id', 'left');
        $builder->join('productos p', 'p.id = c.producto_id', 'left');
        $builder->groupBy('c.usuario_id');
        $builder->orderBy('ultima_actividad', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }
    
    /**
     * Limpiar productos eliminados del carrito
     * Se ejecuta cuando un producto es eliminado de la base de datos
     */
    public function limpiarProductosEliminados()
    {
        // Eliminar items del carrito que referencian productos que ya no existen
        $this->db->query("
            DELETE FROM carrito 
            WHERE producto_id NOT IN (SELECT id FROM productos)
        ");
        
        return $this->db->affectedRows();
    }
    
    /**
     * Obtener carrito con validación de productos existentes
     * Filtra automáticamente productos que ya no existen
     */
    public function getCarritoUsuarioValidado($usuario_id)
    {
        // Primero limpiar productos eliminados
        $this->limpiarProductosEliminados();
        
        // Luego obtener el carrito limpio
        return $this->getCarritoUsuario($usuario_id);
    }
    
    /**
     * Obtener total del carrito con validación de productos existentes
     */
    public function getTotalCarritoValidado($usuario_id)
    {
        // Primero limpiar productos eliminados
        $this->limpiarProductosEliminados();
        
        // Luego calcular el total limpio
        return $this->getTotalCarrito($usuario_id);
    }
}