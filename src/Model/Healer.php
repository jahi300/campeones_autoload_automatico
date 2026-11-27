<?php
namespace Model;
use Model\Personaje;
class Healer extends Personaje{
    private $mana;

    public function __construct($healthPoints,$atkPoints,$defensePoints,$mana){
        parent::__construct($healthPoints,$atkPoints,$defensePoints);
        $this->mana = $mana;
    }

    public function getMana(){
        return $this->mana;
    }

    public function setMana($mana){
        $this->mana = $mana;
    }

    public function MostrarInfo(){
        return parent::MostrarInfo()."`\n Mana:{$this->mana}|";
    }
}