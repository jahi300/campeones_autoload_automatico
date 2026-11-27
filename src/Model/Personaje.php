<?php
namespace Model;
class Personaje{
    private $healthPoints;
    private $atkPoints;
    private $defensePoints;

public function __construct($healthPoints,$atkPoints,$defensePoints){
    $this->healthPoints=$healthPoints;
    $this->atkPoints=$atkPoints;
    $this->defensePoints=$defensePoints;
}

public function getHealthPoints(){
    return $this-> healthPoints;
}
public function getAtkPoints(){
    return $this-> atkPoints;
}
public function getDefensePoints(){
    return $this-> defensePoints;
}

public function setHealthPoints($healthPoints){
    $this->healthPoints =$healthPoints;
}


public function setAtkPoints($atkPoints){
    $this->atkPoints =$atkPoints;
}


public function setDefensePoints($defensePoints){
    $this->defensePoints = $defensePoints;
}
public function MostrarInfo(){
    return"STATS:\n Salud:{$this->healthPoints}|\n Ataque:{$this->atkPoints}|\n Defensa:{$this->defensePoints}|";
}

}