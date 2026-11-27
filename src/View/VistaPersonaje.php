<?php
namespace View;

use Model\Personaje;

class VistaPersonaje{
    /**
     * @param Personaje $personaje
     */
    public function  mostrarPersonaje(Personaje $personaje){
        echo $personaje->MostrarInfo().PHP_EOL;
    }
}