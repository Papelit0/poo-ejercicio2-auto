<?php

namespace Model;

class Bus
{
    private string $placa;
    private int $capacidadPasajeros;
    private float $precioPasaje;
    private int $pasajerosActuales = 0;
    private int $totalPasajeros = 0;

    public function __construct(string $placa, int $capacidad, float $pasaje)
    {
        $this->placa = $placa;
        $this->capacidadPasajeros = $capacidad;
        $this->precioPasaje = $pasaje;
    }

    public function getPlaca()
    {
        return $this->placa;
    }

    public function getCapacidad()
    {
        return $this->capacidadPasajeros;
    }

    public function getPrecioPasaje()
    {
        return $this->precioPasaje;
    }

    public function getPasajerosActuales()
    {
        return $this->pasajerosActuales;
    }

    public function getPasajerosTotales()
    {
        return $this->totalPasajeros;
    }
    public function subirPasajeros(int $pasajeros): void
    {
        if ($pasajeros > 0 && ($this->pasajerosActuales + $pasajeros) <= $this->capacidadPasajeros) {
            $this->pasajerosActuales += $pasajeros;
            $this->totalPasajeros += $pasajeros;
        }
    }

    public function bajarPasajeros(int $pasajeros): void
    {
        if ($pasajeros > 0 && $pasajeros <= $this->pasajerosActuales) {
            $this->pasajerosActuales -= $pasajeros;
        }
    }

    public function getDineroAcumulado()
    {
        return $this->totalPasajeros * $this->precioPasaje;
    }

    public function mostrarInfo()
    {
        return "Placa del bus: {$this->placa} | Capacidad: {$this->capacidadPasajeros} "
            . "| Pasajeros actuales: {$this->pasajerosActuales} "
            . "| Total pasajeros subidos: {$this->totalPasajeros} "
            . "| Total dinero: {$this->getDineroAcumulado()}";
    }
}
