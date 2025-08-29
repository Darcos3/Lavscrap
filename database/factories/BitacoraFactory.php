<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Bitacora;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bitacora>
 */
class BitacoraFactory extends Factory
{
    // protected $model = Bitacora::class;

    public function definition()
    {
        return [
            'user_id'     => $this->faker->sentence(),
            'elemento'      => $this->faker->sentence(),
            'accion'      => $this->faker->sentence(),
            'descripcion' => $this->faker->sentence(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
    }
}
