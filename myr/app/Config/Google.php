<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Google extends BaseConfig
{
    /**
     * Google OAuth Client ID
     * Puede configurarse desde variable de entorno GOOGLE_CLIENT_ID
     */
    public string $clientId = '119987451417-32kkct7vammmojc3uakajasnm084bffj.apps.googleusercontent.com';

    /**
     * Google Maps API Key
     * Puede configurarse desde variable de entorno GOOGLE_MAPS_API_KEY
     */
    public string $mapsApiKey = '';

    /**
     * Constructor para leer valores de variables de entorno si están disponibles
     */
    public function __construct()
    {
        parent::__construct();
        
        // Leer Google Client ID de variable de entorno si existe
        $clientId = getenv('GOOGLE_CLIENT_ID');
        if ($clientId !== false && !empty($clientId)) {
            $this->clientId = $clientId;
        }
        
        // Leer Google Maps API Key de variable de entorno si existe
        $mapsKey = getenv('GOOGLE_MAPS_API_KEY');
        if ($mapsKey !== false && !empty($mapsKey)) {
            $this->mapsApiKey = $mapsKey;
        }
    }
}




