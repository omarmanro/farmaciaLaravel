<?php

namespace Database\Factories;

use App\Models\medicamentoM;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\medicamentoM>
 */
class MedicamentoMFactory extends Factory
{
    protected $model = medicamentoM::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $laboratorios = [
            'Bayer', 'Pfizer', 'Novartis', 'Roche', 'Johnson & Johnson',
            'Merck', 'AbbVie', 'Sanofi', 'GlaxoSmithKline', 'AstraZeneca'
        ];

        $medicamentos = [
            'Paracetamol', 'Ibuprofeno', 'Aspirina', 'Amoxicilina', 'Omeprazol',
            'Loratadina', 'Simvastatina', 'Metformina', 'Atorvastatina', 'Losartán',
            'Amlodipino', 'Enalapril', 'Diclofenaco', 'Prednisona', 'Furosemida'
        ];

        return [
            'nombre' => $this->faker->randomElement($medicamentos) . ' ' . $this->faker->randomElement(['500mg', '250mg', '100mg', '50mg', '20mg']),
            'descripcion' => $this->faker->sentence(10),
            'precio' => $this->faker->randomFloat(2, 5, 500),
            'stock' => $this->faker->numberBetween(0, 1000),
            'codigo_medicamento' => 'MED-' . $this->faker->unique()->numberBetween(10000, 99999),
            'laboratorio' => $this->faker->randomElement($laboratorios),
            'fecha_vencimiento' => $this->faker->dateTimeBetween('+1 month', '+3 years'),
            'activo' => $this->faker->boolean(90), // 90% probabilidad de estar activo
        ];
    }

    /**
     * Indicate that the medicamento is active.
     */
    public function activo(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => true,
        ]);
    }

    /**
     * Indicate that the medicamento has stock.
     */
    public function conStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(10, 1000),
        ]);
    }

    /**
     * Indicate that the medicamento has low stock.
     */
    public function stockBajo(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(0, 5),
        ]);
    }
}