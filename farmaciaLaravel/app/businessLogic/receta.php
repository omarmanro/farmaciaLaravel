<?php

namespace App\businessLogic;

use App\businessLogic\medicamentos; 

class receta {
    
    private array $medicamentos;

    public function __construct() {
        $this->medicamentos = [];
    }

    public function agregarMedicamento(medicamentos $medicamento): void {
        $this->medicamentos[] = $medicamento;
    }

    public function getMedicamentos(): array {
        return $this->medicamentos;
    }

}