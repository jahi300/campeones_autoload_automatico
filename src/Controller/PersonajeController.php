<?php
namespace Controller;

use View\VistaPersonaje;
use Model\Luchador;
use Model\Tirador;

class PersonajeController{
    private $vista;
    /**
     * @param VistaPersonaje $vista 
     */
    public function __construct(VistaPersonaje $vista)
    {
        $this->vista=$vista;
    }
    public function stats()
    {
        $personajes = [
            new Luchador(10,10,10,10),
            new Tirador(10,10,10,10,20),
        ];

        foreach ($personajes as $personaje){
            $this->vista->MostrarPersonaje($personaje);
        }
    }

}