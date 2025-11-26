<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'descripcion', 'precio', 'imagen', 'categoria', 'proveedor', 'tienda_id', 'stock', 'stock_minimo', 'estado_stock'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
    use ProductQueries;
}

// Helper query methods (non-breaking additions)
namespace App\Models;
trait ProductQueries
{
    public function getDistinctCategories(): array
    {
        /** @var Model $this */
        return $this->select('categoria')
            ->where('categoria IS NOT NULL')
            ->groupBy('categoria')
            ->orderBy('categoria', 'ASC')
            ->findAll() ?? [];
    }

    public function findByCategory(?string $category): array
    {
        /** @var Model $this */
        if ($category === null || $category === '' || strtolower($category) === 'todos') {
            return $this->findAll();
        }
        return $this->where('categoria', $category)->findAll();
    }

    public function findByTienda(?int $tiendaId): array
    {
        /** @var Model $this */
        if ($tiendaId === null) {
            return $this->findAll();
        }
        return $this->where('tienda_id', $tiendaId)->findAll();
    }

    public function findByCategoryAndTienda(?string $category, ?int $tiendaId): array
    {
        /** @var Model $this */
        $query = $this;
        
        if ($tiendaId !== null) {
            $query = $query->where('tienda_id', $tiendaId);
        }
        
        if ($category !== null && $category !== '' && strtolower($category) !== 'todos') {
            $query = $query->where('categoria', $category);
        }
        
        return $query->findAll();
    }

    public function getDistinctCategoriesByTienda(?int $tiendaId): array
    {
        /** @var Model $this */
        $query = $this->select('categoria')
            ->where('categoria IS NOT NULL')
            ->groupBy('categoria')
            ->orderBy('categoria', 'ASC');
            
        if ($tiendaId !== null) {
            $query = $query->where('tienda_id', $tiendaId);
        }
        
        return $query->findAll() ?? [];
    }

    public function getTiendasConProductos(): array
    {
        /** @var Model $this */
        return $this->select('tienda_id, COUNT(*) as total_productos')
            ->where('tienda_id IS NOT NULL')
            ->groupBy('tienda_id')
            ->findAll() ?? [];
    }

    /**
     * Actualizar el estado del stock basado en la cantidad disponible
     */
    public function actualizarEstadoStock($productoId)
    {
        $producto = $this->find($productoId);
        if (!$producto) return false;

        $stock = $producto['stock'];
        $stockMinimo = $producto['stock_minimo'];

        $nuevoEstado = 'disponible';
        if ($stock == 0) {
            $nuevoEstado = 'agotado';
        } elseif ($stock <= $stockMinimo) {
            $nuevoEstado = 'bajo_stock';
        }

        return $this->update($productoId, ['estado_stock' => $nuevoEstado]);
    }

    /**
     * Reducir stock de un producto
     */
    public function reducirStock($productoId, $cantidad = 1)
    {
        $producto = $this->find($productoId);
        if (!$producto) return false;

        $nuevoStock = max(0, $producto['stock'] - $cantidad);
        $resultado = $this->update($productoId, ['stock' => $nuevoStock]);
        
        if ($resultado) {
            $this->actualizarEstadoStock($productoId);
        }
        
        return $resultado;
    }

    /**
     * Aumentar stock de un producto
     */
    public function aumentarStock($productoId, $cantidad = 1)
    {
        $producto = $this->find($productoId);
        if (!$producto) return false;

        $nuevoStock = $producto['stock'] + $cantidad;
        $resultado = $this->update($productoId, ['stock' => $nuevoStock]);
        
        if ($resultado) {
            $this->actualizarEstadoStock($productoId);
        }
        
        return $resultado;
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getProductosStockBajo()
    {
        return $this->where('estado_stock', 'bajo_stock')
                   ->orWhere('estado_stock', 'agotado')
                   ->findAll();
    }

    /**
     * Verificar si un producto tiene stock suficiente
     */
    public function tieneStockSuficiente($productoId, $cantidad = 1)
    {
        $producto = $this->find($productoId);
        return $producto && $producto['stock'] >= $cantidad;
    }

    /**
     * Buscar productos por nombre o descripción
     */
    public function buscarProductos($termino, $categoria = null, $tiendaId = null)
    {
        /** @var Model $this */
        $query = $this->groupStart()
            ->like('nombre', $termino)
            ->orLike('descripcion', $termino)
            ->groupEnd();
        
        if ($categoria !== null && $categoria !== '' && strtolower($categoria) !== 'todos') {
            $query = $query->where('categoria', $categoria);
        }
        
        if ($tiendaId !== null) {
            $query = $query->where('tienda_id', $tiendaId);
        }
        
        return $query->findAll();
    }
}