<?php

namespace App\Servicios;

use App\businessLogic\sucursal;
use App\Models\inventarioM;
use App\Models\medicamentoM;
use App\Models\sucursalM;
use App\businessLogic\inventario;
use App\businessLogic\medicamentos;

use Illuminate\Support\Facades\DB;

class baseDatos
{

    private static ?baseDatos $instance = null;
    private function __construct()
    {
    }
    // Evita clonación
    private function __clone()
    {
    }
    // Evita unserialización
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
    public static function getInstance(): baseDatos
    {
        if (self::$instance === null) {
            self::$instance = new baseDatos();
        }
        return self::$instance;
    }
    public function obtenerTodasLasSucursales(): array
    {
        $sucursales = sucursalM::all();
        $sucursalesDominio = [];

        foreach ($sucursales as $sucursal) {
            $sucursalesDominio[] = new sucursal(
                $sucursal->idSucursal,
                $sucursal->nombre
            );
        }

        return $sucursalesDominio;
    }
    public function obtenerTodosLosMedicamentos(): array
    {
        $medicamentos = medicamentoM::all();
        $medicamentosDominio = [];
        foreach ($medicamentos as $medicamento) {
            $idDeLaBD = $medicamento->getKey();
            $medicamentosDominio[$idDeLaBD] = new medicamentos(
                $idDeLaBD,
                $medicamento->nombre,
                $medicamento->gramaje
            );
        }
        return $medicamentosDominio;
    }

    public function getInventario(int $sucursalId): inventario
    {
        $inventarios = inventarioM::where('idSucursal', $sucursalId)->get();
        $inventarioArray = [];
        foreach ($inventarios as $inventario) {
            $inventarioArray[$inventario->idMedicamento] = [
                'stockActual' => $inventario->stockActual,
                'stockMinimo' => $inventario->stockMinimo,
                'stockMaximo' => $inventario->stockMaximo,
            ];
        }

        return new inventario($sucursalId, $inventarioArray);
    }

    public function obtenerMedicamentoPorId(int $idMedicamento): ?medicamentos
    {
        $medicamento = medicamentoM::find($idMedicamento);
        if (!$medicamento) {
            return null;
        }
        return new medicamentos($medicamento->getKey(), $medicamento->nombre, $medicamento->gramaje);
    }

    public function beginTransaction(): void
    {
        DB::beginTransaction();
    }

    public function commitTransaction(): void
    {
        DB::commit();
    }

    public function rollbackTransaction(): void
    {
        DB::rollBack();
    }

    public function obtenerSucursal(int $idSucursal): ?sucursal
    {
        $sucursal = sucursalM::find($idSucursal);
        if ($sucursal) {
            return new sucursal($sucursal->idSucursal, $sucursal->nombre);
        }
        return null;
    }
    public function updateExistencias(int $idSucursal, medicamentos $medicamentoDomain, int $cantidad): void
    {
        $inventario = inventarioM::where('idSucursal', $idSucursal)
            ->where('idMedicamento', $medicamentoDomain->getId())
            ->first();

        if (!$inventario) {
            throw new \Exception("Inventario no encontrado para la sucursal y medicamento dados.");
        }

        $nuevoStock = max(0, $inventario->stockActual - $cantidad);


        inventarioM::where('idSucursal', $idSucursal)
            ->where('idMedicamento', $medicamentoDomain->getId())
            ->update(['stockActual' => $nuevoStock]);

    }



}