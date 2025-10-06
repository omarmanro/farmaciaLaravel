<?php

namespace App\businessLogic;

use App\businessLogic\receta;
use App\businessLogic\inventario;
use App\Servicios\baseDatos;

class sucursal {
    private int $id;
    private string $nombre;
    private inventario $inventario;

    public function __construct(int $idSucursal, string $nombre)
    {
        $this->id = $idSucursal;
        $this->nombre = $nombre;
        $this->inventario = baseDatos::getInstance()->getInventario($this->id); 
    }

    public function getInventario() : inventario {
        return $this->inventario; 
    }
    public function getId() : int {
        return $this->id; 
    }
    public function getNombre() : string {
        return $this->nombre;
    }
    

}