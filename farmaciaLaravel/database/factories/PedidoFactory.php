<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedido>
 */
class PedidoFactory extends Factory
{
    protected $model = Pedido::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $estados = [
            Pedido::ESTADO_PENDIENTE,
            Pedido::ESTADO_PROCESANDO,
            Pedido::ESTADO_COMPLETADO,
            Pedido::ESTADO_CANCELADO
        ];

        return [
            'user_id' => User::factory(),
            'numero_pedido' => Pedido::generarNumeroPedido(),
            'estado' => $this->faker->randomElement($estados),
            'total' => $this->faker->randomFloat(2, 10, 1000),
            'fecha_pedido' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'observaciones' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the pedido is pending.
     */
    public function pendiente(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => Pedido::ESTADO_PENDIENTE,
        ]);
    }

    /**
     * Indicate that the pedido is completed.
     */
    public function completado(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => Pedido::ESTADO_COMPLETADO,
        ]);
    }

    /**
     * Indicate that the pedido is cancelled.
     */
    public function cancelado(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => Pedido::ESTADO_CANCELADO,
        ]);
    }
}