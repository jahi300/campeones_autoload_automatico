<?php

namespace Model;
use Model\Personaje;
class Luchador extends Personaje{
    private $reduccionDanio;

public function __construct($healthPoints,$atkPoints,$defensePoints,$reduccionDanio){
    parent::__construct($healthPoints,$atkPoints,$defensePoints);
    $this->reduccionDanio = $reduccionDanio;
}

public function getReduccionDanio(){
    return $this->reduccionDanio;
}

public function setReduccionDanio($reduccionDanio){
    $this->reduccionDanio = $reduccionDanio;
}
 
public function MostrarInfo(){
    return parent::MostrarInfo()."\n Reduccion de Danio:{$this->reduccionDanio}|";
}
}