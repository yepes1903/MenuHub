<?php

namespace App\Services;

class GeocodingService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = getenv('GOOGLE_MAPS_API_KEY');
    }

    /**
     * Obtener coordenadas de una dirección usando Google Geocoding API
     */
    public function getCoordinatesFromAddress($address)
    {
        if (empty($this->apiKey)) {
            log_message('error', 'Google Maps API Key no configurada');
            return $this->getDefaultCoordinates();
        }

        // Limpiar y formatear la dirección
        $address = $this->formatAddress($address);
        
        // URL de la API de Geocoding
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key=" . $this->apiKey;
        
        try {
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data['status'] === 'OK' && !empty($data['results'])) {
                $location = $data['results'][0]['geometry']['location'];
                return [
                    'lat' => $location['lat'],
                    'lng' => $location['lng'],
                    'formatted_address' => $data['results'][0]['formatted_address'],
                    'status' => 'success'
                ];
            } else {
                log_message('warning', 'Geocoding falló para dirección: ' . $address . ' - Status: ' . $data['status']);
                return $this->getDefaultCoordinates();
            }
        } catch (\Exception $e) {
            log_message('error', 'Error en geocoding: ' . $e->getMessage());
            return $this->getDefaultCoordinates();
        }
    }

    /**
     * Formatear dirección para mejor geocodificación
     */
    private function formatAddress($address)
    {
        // Agregar "Medellín, Colombia" si no está presente
        $address = trim($address);
        if (!stripos($address, 'medellín') && !stripos($address, 'colombia')) {
            $address .= ', Medellín, Colombia';
        }
        
        return $address;
    }

    /**
     * Obtener coordenadas por defecto (Medellín)
     */
    private function getDefaultCoordinates()
    {
        // Coordenadas fijas del centro de Medellín
        $lat = 6.2442;
        $lng = -75.5812;
        
        return [
            'lat' => $lat,
            'lng' => $lng,
            'formatted_address' => 'Medellín, Antioquia, Colombia',
            'status' => 'default'
        ];
    }

    /**
     * Obtener dirección desde coordenadas (Geocoding inverso)
     */
    public function getAddressFromCoordinates($lat, $lng)
    {
        if (empty($this->apiKey)) {
            return 'Dirección no disponible';
        }

        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$lat},{$lng}&key={$this->apiKey}";
        
        try {
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data['status'] === 'OK' && !empty($data['results'])) {
                return $data['results'][0]['formatted_address'];
            }
        } catch (\Exception $e) {
            log_message('error', 'Error en geocoding inverso: ' . $e->getMessage());
        }
        
        return 'Dirección no disponible';
    }

    /**
     * Validar si una dirección es válida
     */
    public function validateAddress($address)
    {
        $coordinates = $this->getCoordinatesFromAddress($address);
        return $coordinates['status'] === 'success';
    }
}
