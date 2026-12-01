<?php

namespace Controller;

use Model\Bus;
use View\VistaBus;

class BusController
{
    private VistaBus $vista;

    public function __construct(VistaBus $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarBus()
    {
        $capacidadAleatoria = (rand(0,40));
        $bus1 = new Bus("TYH-589", $capacidadAleatoria ,3600);
        $bus1->subirPasajeros(11);
        $bus1->bajarPasajeros(3);
        $bus1->subirPasajeros(19);
        $this->vista->mostrarBus($bus1);
        $capacidadAleatoria2 = (rand(0,30));
        $bus2 = new Bus("PLC-789", $capacidadAleatoria2, 3950);
        $bus2->subirPasajeros(16);
        $bus2->subirPasajeros(9); 
        $bus2->bajarPasajeros(4);
        $this->vista->mostrarBus($bus2);
    }
}
