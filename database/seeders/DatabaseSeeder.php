<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\Rol;
use App\Models\User;
use App\Models\Bitacora;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // = Usuarios- 1) Sadmin, 2) Admin, 3) Seller ===================================
        \App\Models\User::factory()->create([
            'name' => 'Sadmin',
            'email' => 'sadmin@test.com',
            'password' => Hash::make('12345678')
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678')
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Seller',
            'email' => 'seller@test.com',
            'password' => Hash::make('12345678')
        ]);

        // = ROLES- 1) SuperAdmin, 2) Admin, 3) Vendedor ===================================
        \App\Models\Rol::factory()->create([
            'user_id' => 1,
            'rol' => 1, 
            'descripcion' => 'SuperAdmin'
        ]);

        \App\Models\Rol::factory()->create([
            'user_id' => 2,
            'rol' => 2, 
            'descripcion' => 'Admin'
        ]);

        \App\Models\Rol::factory()->create([
            'user_id' => 3,
            'rol' => 3, 
            'descripcion' => 'Vendedor'
        ]);

        // = Bitacora-  ===================================
        \App\Models\Bitacora::factory()->create([
            'user_id' => 1,
            'elemento' => 'Automatizacion', 
            'accion' => 'Obtener productos',
            'descripcion' => 'Se obtiene los productos desde Alegra'
        ]);

        // = Configuraciones-  ===================================
        \App\Models\Configuracion::Create([
            'base_url' => "https://api.alegra.com/api/v1/items", 
            'user' => "ferreteriaelectroventas@gmail.com", 
            'password' => "Ferreteria100*", 
            'api_key' => null, 
            'client_secret' => null,
            'tipo' => "Alegra"
        ]);

        \App\Models\Configuracion::Create([
            'base_url' => "https://sellercenter-api.falabella.com", 
            'user' => "ferreteriaelectroventas@gmail.com", 
            'password' => "Tecnologiafelectroventas123*", 
            'api_key' => "8d5293f60a5537d841efb3dd36b695628aac5a42", 
            'client_secret' => null,
            'tipo' => "Falabella"
        ]);

        \App\Models\Configuracion::Create([
            'base_url' => "https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn", 
            'user' => "ferreteriaelectroventas@gmail.com", 
            'password' => "Ckdermv74.", 
            'api_key' => "QferUtzWZEJPYYkG78WGHhF4SOdAzqwzdVbvGd/0", 
            'client_secret' => null,
            'tipo' => "Exito"
        ]);
    }
}
