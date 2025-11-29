<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Juegos extends Controller
{
    public function juego1()
    {
        // Capturar el output del archivo PHP
        ob_start();
        include(APPPATH . '../public/juegos/1.php');
        $gameContent = ob_get_clean();
        
        // Retornar el contenido procesado
        return $this->response->setBody($gameContent);
    }
}
