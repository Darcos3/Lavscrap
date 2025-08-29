<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Rol;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rol>
 */
class RolFactory extends Factory
{
    // protected $model = Bitacora::class;

    public function definition()
    {
        return [
            'user_id'     => $this->faker->sentence(),
            'rol'         => $this->faker->sentence(),
            'descripcion' => $this->faker->sentence(),
            'status'      => $this->faker->sentence(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
    }
}
