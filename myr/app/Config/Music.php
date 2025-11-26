<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Music extends BaseConfig
{
    /**
     * Configuración de la API de Audius
     */
    public $audiusBaseUrl = 'https://api.audius.co';
    
    /**
     * Timeout para las peticiones HTTP (en segundos)
     */
    public $timeout = 30;
    
    /**
     * Límite por defecto para las búsquedas
     */
    public $defaultLimit = 20;
    
    /**
     * Límite máximo para las búsquedas
     */
    public $maxLimit = 100;
    
    /**
     * Configuración de caché (en minutos)
     */
    public $cacheTime = 60;
    
    /**
     * Géneros musicales disponibles
     */
    public $availableGenres = [
        'pop' => 'Pop',
        'rock' => 'Rock',
        'electronic' => 'Electrónica',
        'jazz' => 'Jazz',
        'classical' => 'Clásica',
        'hip-hop' => 'Hip Hop',
        'country' => 'Country',
        'reggae' => 'Reggae',
        'blues' => 'Blues',
        'folk' => 'Folk'
    ];
    
    /**
     * Configuración del reproductor
     */
    public $playerConfig = [
        'autoplay' => false,
        'loop' => false,
        'shuffle' => false,
        'defaultVolume' => 50,
        'showLyrics' => false
    ];
}
