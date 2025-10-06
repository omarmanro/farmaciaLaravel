<?php

namespace App\businessLogic;
use App\businessLogic\inventario;
use App\businessLogic\medicamentos;
use App\businessLogic\receta;
use App\businessLogic\sucursal;
use App\Servicios\baseDatos;
use Illuminate\Database\Eloquent\Collection;

class modelo {
    private baseDatos $bd; 
    
    public function __construct() {
        $this->bd = baseDatos::getInstance();
    }

   public function surtirReceta(receta $receta, sucursal $sucursal) : void {
    $this->bd->beginTransaction(); 
    try {
        foreach ($receta->getMedicamentos() as $medicamento) {
            $medId = $medicamento->getId();   
            $cantidad = $medicamento->getCantidad(); 
            $nombre = $medicamento->getNombre();
    
            
            $stockActual = $sucursal->getInventario()->obtenerExistencias($medicamento);

          
            if ($stockActual < $cantidad) {
                throw new \Exception("No hay suficiente stock para el medicamento: $nombre");
            }

            $sucursal->getInventario()->restarExistencias($medicamento, $cantidad);
        }
        
        
        $this->bd->commitTransaction();
        //regresar mensaje de exito a la vista




    } catch(\Exception $e) {
        $this->bd->rollbackTransaction();
        throw $e; 
    }
}

    public function obtenerTodasLasSucursales() : array {
        return $this->bd->obtenerTodasLasSucursales();
    }

    public function obtenerTodosLosMedicamentos() : array {
        return $this->bd->obtenerTodosLosMedicamentos();
    }

    public function obtenerInventarioSucursal(int $idSucursal) : ?inventario {
        return $this->bd->getInventario($idSucursal);
    }

    public function obtenerMedicamentoPorId(int $idMedicamento): medicamentos {
        return $this->bd->obtenerMedicamentoPorId($idMedicamento); 
    }

    public function obtenerSucursalPorId(int $idSucursal) : ?sucursal {
       return $this->bd->obtenerSucursal($idSucursal);
    }
}

