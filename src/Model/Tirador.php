<?php

namespace Model;
use Model\Personaje;
class Tirador extends Personaje{
    private $probCritica;
    private $danioCritico;

    public function __construct($healthPoints,$atkPoints,$defensePoints,$probCritica,$danioCritico){
        parent::__construct($healthPoints,$atkPoints,$defensePoints);
        $this->probCritica = $probCritica;
        $this->danioCritico = $danioCritico;
    }

    public function getProbCritica(){
        return $this->probCritica;
    }

    public function setProbCritica($probCritica){
        $this->probCritica = $probCritica;
    }

    public function getDanioCritico(){
        return $this->danioCritico;
    }

    public function setDanioCritico($danioCritico){
        $this->danioCritico = $danioCritico;
    }

    public function MostrarInfo(){
        return parent::MostrarInfo()."`\n Probabilidad de Crítico:{$this->probCritica}%|`\n Daño Crítico:{$this->danioCritico}|";
    }
}