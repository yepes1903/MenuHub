<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {   
        // Obtener productos destacados para mostrar en la página principal
        $productModel = new \App\Models\ProductModel();
        $products = $productModel->findAll(3); // Obtener solo 3 productos
        
        $data = [
            'titulo' => 'Index - MenuHub',
            'products' => $products
        ];
        return view('main', $data);
    }
    public function instructivo(): string
    {   
        return view('Instructivo/instructivo');
    }
    public function player(): string
    {   
        return view('player');
    }

    public function locales(): string
    {
        $data = [ 'titulo' => 'Locales - MenuHub' ];
        return view('locales', $data);
    }

    public function localesData()
    {
        // Obtener datos reales de la base de datos
        $tiendaModel = new \App\Models\TiendaModel();
        
        // Obtener solo tiendas activas
        $tiendas = $tiendaModel->getTiendasActivas();
        
        log_message('debug', 'Tiendas encontradas: ' . count($tiendas));
        
        // Servicio de geocodificación
        $geocodingService = new \App\Services\GeocodingService();
        
        // Formatear los datos para el frontend
        $tiendasFormateadas = [];
        foreach ($tiendas as $tienda) {
            // Intentar geocodificar dirección con Google (Medellín)
            $geo = $geocodingService->getCoordinatesFromAddress($tienda['direccion'] ?? 'Medellín, Colombia');
            $coordenadas = [ 'lat' => $geo['lat'], 'lng' => $geo['lng'] ];
            $geoStatus = $geo['status'] ?? 'default';
            $formattedAddress = $geo['formatted_address'] ?? ($tienda['direccion'] ?? 'Medellín, Antioquia');

            // Si la geocodificación no fue exitosa, usar coordenadas manuales (si existen)
            if ($geoStatus !== 'success') {
                $manual = $this->obtenerCoordenadasManuales($tienda['id'], $tienda['direccion']);
                $coordenadas = $manual;
                $geoStatus = $manual ? 'fixed' : 'default';
                $formattedAddress = $tienda['direccion'] ?? $formattedAddress;
            }
            
            log_message('debug', 'Tienda: ' . $tienda['tienda_nombre'] . ' - Dirección: ' . $tienda['direccion'] . ' - Coordenadas: ' . json_encode($coordenadas));
            
            $tiendasFormateadas[] = [
                'id' => $tienda['id'],
                'nombre' => $tienda['tienda_nombre'],
                'propietario_nombre' => $tienda['propietario_nombre'],
                'lat' => $coordenadas['lat'],
                'lng' => $coordenadas['lng'],
                'direccion' => $formattedAddress,
                'direccion_original' => $tienda['direccion'],
                'telefono' => $tienda['telefono'],
                'horarios' => $tienda['horario'] ?: 'Lun-Dom: 8:00 AM - 10:00 PM',
                'categoria' => $tienda['categoria'],
                'estado' => $tienda['estado'],
                'servicios' => $this->generarServiciosPorCategoria($tienda['categoria']),
                'rating' => $this->obtenerRatingRealTienda($tienda['id']),
                'imagen' => base_url('images/store-default.png'),
                'descripcion' => "Local especializado en {$tienda['categoria']} - {$tienda['tienda_nombre']}",
                'geocoding_status' => $geoStatus
            ];
        }
        
        // Si no hay tiendas en la base de datos, mostrar mensaje informativo
        if (empty($tiendasFormateadas)) {
            $tiendasFormateadas = [
                [
                    'id' => 0,
                    'nombre' => 'No hay locales registrados',
                    'propietario_nombre' => 'Sistema',
                    'lat' => 6.2442,
                    'lng' => -75.5812,
                    'direccion' => 'Medellín, Antioquia',
                    'telefono' => '+57 300 651 8829',
                    'horarios' => 'Lun-Dom: 8:00 AM - 10:00 PM',
                    'categoria' => 'General',
                    'estado' => 'activo',
                    'servicios' => ['Delivery', 'Recogida'],
                    'rating' => 0,
                    'imagen' => base_url('images/store-default.png'),
                    'descripcion' => 'Aún no hay locales registrados en el sistema. ¡Sé el primero en registrarte!',
                    'geocoding_status' => 'default'
                ]
            ];
        }
        
        return $this->response->setJSON($tiendasFormateadas);
    }
    
    /**
     * Método de prueba para verificar el sistema de coordenadas
     */
    public function testCoordenadas()
    {
        $direccionesPrueba = [
            'Calle 44 # 31-33',
            'Carrera 70 # 45-23',
            'Centro de Medellín',
            'El Poblado',
            'Laureles',
            'Calle 30 # 20-15',
            'Carrera 50 # 30-40'
        ];
        
        $resultados = [];
        foreach ($direccionesPrueba as $direccion) {
            $coordenadas = $this->generarCoordenadasPorDireccion($direccion);
            $resultados[] = [
                'direccion' => $direccion,
                'coordenadas' => $coordenadas
            ];
        }
        
        return $this->response->setJSON([
            'success' => true,
            'mensaje' => 'Sistema de coordenadas funcionando',
            'resultados' => $resultados
        ]);
    }
    
    
    /**
     * Obtener coordenadas manuales para cada tienda específica
     */
    private function obtenerCoordenadasManuales($tiendaId, $direccion)
    {
        // Usar la configuración de coordenadas
        $coordenadasConfig = \App\Config\CoordenadasTiendas::obtenerCoordenadas($tiendaId);
        
        if ($coordenadasConfig) {
            log_message('debug', "Usando coordenadas manuales para tienda ID: $tiendaId - {$coordenadasConfig['descripcion']}");
            return [
                'lat' => $coordenadasConfig['lat'],
                'lng' => $coordenadasConfig['lng']
            ];
        }
        
        // Si no hay coordenada manual, usar coordenadas por defecto del centro
        log_message('debug', "No hay coordenadas manuales para tienda ID: $tiendaId, usando centro de Medellín");
        return ['lat' => 6.2442, 'lng' => -75.5812];
    }
    
    /**
     * Generar servicios basados en la categoría del local
     */
    private function generarServiciosPorCategoria($categoria)
    {
        $serviciosBase = ['Delivery', 'Recogida', 'Comida para llevar'];
        
        switch (strtolower($categoria)) {
            case 'restaurante':
                return array_merge($serviciosBase, ['Terraza', 'Estacionamiento']);
            case 'café':
                return array_merge($serviciosBase, ['WiFi', 'Terraza']);
            case 'panadería':
                return array_merge($serviciosBase, ['Productos frescos']);
            case 'supermercado':
                return array_merge($serviciosBase, ['Estacionamiento', 'Productos frescos']);
            default:
                return $serviciosBase;
        }
    }
    
    /**
     * Obtener rating real de la tienda basado en reseñas
     */
    private function obtenerRatingRealTienda($tienda_id)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $stats = $reviewModel->getAverageTiendaRating($tienda_id);
        
        if ($stats && $stats['total_reviews'] > 0) {
            return round($stats['average_rating'], 1);
        }
        
        // Si no hay reseñas, devolver 0
        return 0;
    }
    
    /**
     * Generar rating aleatorio temporal (hasta implementar sistema de reseñas)
     */
    private function generarRatingAleatorio()
    {
        return round(4.0 + (mt_rand(0, 20) / 10), 1); // Rating entre 4.0 y 5.0
    }

}
