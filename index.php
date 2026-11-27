<?php
require_once __DIR__. '/vendor/autoload.php';
use View\VistaPersonaje;
use Controller\PersonajeController;


$vista=new VistaPersonaje();
$controller=new PersonajeController($vista);

$controller->stats();