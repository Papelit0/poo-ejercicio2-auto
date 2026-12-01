<?php

namespace View;

use Model\Bus;

class VistaBus
{
    public function mostrarBus(Bus $bus)
    {
        echo $bus->mostrarInfo() . "<br>";
    }
}
