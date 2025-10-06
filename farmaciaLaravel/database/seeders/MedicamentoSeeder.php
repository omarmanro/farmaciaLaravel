<?php

namespace Database\Seeders;

use App\Models\medicamentoM;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usar transacción para asegurar integridad de datos
        DB::transaction(function () {
            // Verificar si ya existen medicamentos para evitar duplicados
            if (medicamentoM::count() > 0) {
                $this->command->info('Los medicamentos ya existen. Saltando seeder...');
                return;
            }

            // Crear medicamentos comunes con datos específicos
            $this->crearMedicamentosComunes();
            
            // Crear medicamentos adicionales usando factory
            $this->crearMedicamentosAdicionales();
        });
    }

    /**
     * Crear medicamentos comunes con datos específicos
     */
    private function crearMedicamentosComunes(): void
    {
        $medicamentosComunes = [
            [
                'nombre' => 'Paracetamol 500mg',
                'descripcion' => 'Analgésico y antipirético para el alivio del dolor y la fiebre',
                'precio' => 15.50,
                'stock' => 500,
                'codigo_medicamento' => 'MED-00001',
                'laboratorio' => 'Bayer',
                'fecha_vencimiento' => '2025-12-31',
                'activo' => true
            ],
            [
                'nombre' => 'Ibuprofeno 400mg',
                'descripcion' => 'Antiinflamatorio no esteroideo para el alivio del dolor e inflamación',
                'precio' => 22.75,
                'stock' => 300,
                'codigo_medicamento' => 'MED-00002',
                'laboratorio' => 'Pfizer',
                'fecha_vencimiento' => '2025-10-15',
                'activo' => true
            ],
            [
                'nombre' => 'Amoxicilina 500mg',
                'descripcion' => 'Antibiótico de amplio espectro para infecciones bacterianas',
                'precio' => 45.00,
                'stock' => 150,
                'codigo_medicamento' => 'MED-00003',
                'laboratorio' => 'Novartis',
                'fecha_vencimiento' => '2025-08-20',
                'activo' => true
            ],
            [
                'nombre' => 'Omeprazol 20mg',
                'descripcion' => 'Inhibidor de la bomba de protones para el tratamiento de la acidez',
                'precio' => 35.25,
                'stock' => 200,
                'codigo_medicamento' => 'MED-00004',
                'laboratorio' => 'AstraZeneca',
                'fecha_vencimiento' => '2025-11-10',
                'activo' => true
            ],
            [
                'nombre' => 'Loratadina 10mg',
                'descripcion' => 'Antihistamínico para el tratamiento de alergias',
                'precio' => 18.90,
                'stock' => 400,
                'codigo_medicamento' => 'MED-00005',
                'laboratorio' => 'Johnson & Johnson',
                'fecha_vencimiento' => '2025-09-05',
                'activo' => true
            ],
            [
                'nombre' => 'Aspirina 100mg',
                'descripcion' => 'Antiagregante plaquetario para prevención cardiovascular',
                'precio' => 12.30,
                'stock' => 600,
                'codigo_medicamento' => 'MED-00006',
                'laboratorio' => 'Bayer',
                'fecha_vencimiento' => '2026-01-15',
                'activo' => true
            ],
            [
                'nombre' => 'Metformina 850mg',
                'descripcion' => 'Antidiabético oral para el control de la glucosa',
                'precio' => 28.50,
                'stock' => 250,
                'codigo_medicamento' => 'MED-00007',
                'laboratorio' => 'Merck',
                'fecha_vencimiento' => '2025-07-30',
                'activo' => true
            ],
            [
                'nombre' => 'Simvastatina 20mg',
                'descripcion' => 'Estatina para el control del colesterol',
                'precio' => 42.80,
                'stock' => 180,
                'codigo_medicamento' => 'MED-00008',
                'laboratorio' => 'Pfizer',
                'fecha_vencimiento' => '2025-12-01',
                'activo' => true
            ],
            [
                'nombre' => 'Enalapril 10mg',
                'descripcion' => 'Inhibidor de la ECA para el tratamiento de la hipertensión',
                'precio' => 25.60,
                'stock' => 320,
                'codigo_medicamento' => 'MED-00009',
                'laboratorio' => 'Sanofi',
                'fecha_vencimiento' => '2025-06-25',
                'activo' => true
            ],
            [
                'nombre' => 'Diclofenaco 50mg',
                'descripcion' => 'Antiinflamatorio no esteroideo para dolor e inflamación',
                'precio' => 19.75,
                'stock' => 5, // Stock bajo para pruebas
                'codigo_medicamento' => 'MED-00010',
                'laboratorio' => 'Novartis',
                'fecha_vencimiento' => '2025-04-10',
                'activo' => true
            ]
        ];

        // Inserción masiva para mejor rendimiento
        medicamentoM::insert($medicamentosComunes);
        
        $this->command->info('Creados ' . count($medicamentosComunes) . ' medicamentos comunes.');
    }

    /**
     * Crear medicamentos adicionales usando factory
     */
    private function crearMedicamentosAdicionales(): void
    {
        try {
            // Crear medicamentos adicionales usando factory
            medicamentoM::factory(40)->activo()->conStock()->create();
            $this->command->info('Creados 40 medicamentos adicionales con stock.');
            
            // Crear algunos medicamentos con stock bajo
            medicamentoM::factory(10)->activo()->stockBajo()->create();
            $this->command->info('Creados 10 medicamentos con stock bajo.');
            
            // Crear algunos medicamentos inactivos
            medicamentoM::factory(5)->state(['activo' => false])->create();
            $this->command->info('Creados 5 medicamentos inactivos.');
            
        } catch (\Exception $e) {
            $this->command->error('Error creando medicamentos adicionales: ' . $e->getMessage());
            throw $e;
        }
    }
}