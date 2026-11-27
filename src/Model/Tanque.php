<?php

namespace Model;
use Model\Personaje;
class Tanque extends Personaje{
    private $regeVida;

    public function __construct($healthPoints,$atkPoints,$defensePoints,$regeVida){
        parent::__construct($healthPoints,$atkPoints,$defensePoints);
        $this->regeVida = $regeVida;
    }

    public function getRegeVida(){
        return $this->regeVida;
    }

    public function setRegeVida($regeVida){
        $this->regeVida = $regeVida;
    }

    public function MostrarInfo(){
        return parent::MostrarInfo()."`\n Regeneración de Vida:{$this->regeVida}|";
    }
}