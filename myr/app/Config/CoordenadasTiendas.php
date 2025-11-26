<?php

namespace App\Config;

/**
 * Configuración de coordenadas manuales para tiendas
 * 
 * Para agregar o modificar coordenadas:
 * 1. Busca el ID de la tienda en la base de datos
 * 2. Agrega o modifica la entrada en el array $coordenadas
 * 3. Usa coordenadas reales de Medellín, Colombia
 * 
 * Herramientas útiles:
 * - Google Maps: https://maps.google.com
 * - Coordenadas de Medellín: https://www.latlong.net/
 */
class CoordenadasTiendas
{
    /**
     * Coordenadas manuales para cada tienda
     * 
     * Formato: ID_TIENDA => ['lat' => LATITUD, 'lng' => LONGITUD]
     */
    public static $coordenadas = [
        // ID 1: Animal Cocina - Calle 44 # 31-33
        1 => [
            'lat' => 6.2442, 
            'lng' => -75.5812,
            'descripcion' => 'Centro de Medellín'
        ],
        
        // ID 2: Hector Sex Shop - Calle 44 # 31-35  
        2 => [
            'lat' => 6.2450, 
            'lng' => -75.5800,
            'descripcion' => 'Cerca del centro, ligeramente al norte'
        ],
        
        // ID 3: Brosty Pollo - Calle 45 # 30-31
        3 => [
            'lat' => 6.2460, 
            'lng' => -75.5790,
            'descripcion' => 'Centro-norte'
        ],
        
        // ID 4: Brosty Hermano - Calle 45 # 30-30
        4 => [
            'lat' => 6.2470, 
            'lng' => -75.5780,
            'descripcion' => 'Centro-norte, más al norte'
        ],
        
        // Agregar más tiendas aquí...
        // 5 => ['lat' => 6.2480, 'lng' => -75.5770, 'descripcion' => 'Nueva tienda'],
    ];
    
    /**
     * Obtener coordenadas para una tienda específica
     */
    public static function obtenerCoordenadas($tiendaId)
    {
        return self::$coordenadas[$tiendaId] ?? null;
    }
    
    /**
     * Obtener todas las coordenadas
     */
    public static function obtenerTodas()
    {
        return self::$coordenadas;
    }
    
    /**
     * Verificar si existe coordenada para una tienda
     */
    public static function existeCoordenada($tiendaId)
    {
        return isset(self::$coordenadas[$tiendaId]);
    }
}




