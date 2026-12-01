<?php
require __DIR__ . "/vendor/autoload.php";
use Controller\BusController;
use View\VistaBus;

$vista = new VistaBus();
$mostrarController = new BusController($vista);

$mostrarController->mostrarBus();
