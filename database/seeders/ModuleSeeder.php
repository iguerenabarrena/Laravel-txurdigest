<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module; ;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Diseño de Interfaces Web',
                'code' => 'DIW',
                'teacher_id' => 1,
            ],
            [
                'name' => 'Desarrollo Web en Entorno Servidor',
                'code' => 'DWES',
                'teacher_id' => 2,
            ],
            [
                'name' => 'Desarrollo Web en Entorno Cliente',
                'code' => 'DWEC',
                'teacher_id' => 1,
            ],
            [
                'name' => 'Despliegue de Aplicaciones Web',
                'code' => 'DAW',
                'teacher_id' => 3,
            ],
        ];

        foreach ($modules as $module) {
            Module::create($module);
        }
    }
}
