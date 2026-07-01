<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ArmyCorp;
use App\Models\Quarter;
use App\Models\Company;
use App\Models\Soldier;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $infanteria = ArmyCorp::create(['denominacion' => 'Infanteria']);
        $artilleria = ArmyCorp::create(['denominacion' => 'Artilleria']);
        $caballeria = ArmyCorp::create(['denominacion' => 'Caballeria']);


        $cuartel1 = Quarter::create(['nombre'=> 'Canton Militar 2', 'ubicacion' => 'Armenia']);
        $cuartel2 = Quarter::create(['nombre'=> 'Batallon de Popayan', 'ubicacion' => 'Popayan']);
        $cuartel3 = Quarter::create(['nombre'=> 'Base Militar Tolemaida', 'ubicacion' => 'Melgar']);


        $logistica = Company::create(['actividad' => 'Logistica']);
        $combate   = Company::create(['actividad' => 'Combate']);
        $sanidad   = Company::create(['actividad' => 'Sanidad y Salud']);


        $guardia   = Service::create(['actividad_servicio' => 'Guardia Nocturno']);
        $patrullaje = Service::create(['actividad_servicio' => 'Patrullaje Urbano']);
        $cocina     = Service::create(['actividad_servicio' => 'Apoyo en Cocina']);
        $enfermeria = Service::create(['actividad_servicio' => 'Primeros Auxilios']);


        $soldier1 = Soldier::create([
            'nombre' => 'Edwin',
            'apellido' => 'Rivera',
            'grado' => 'cabo',
            'army_Corp_id' => $infanteria->id,
            'quarter_id' => $cuartel1->id,
            'company_id' => $logistica->id
        ]);


        $soldier2 = Soldier::create([
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'grado' => 'sargento',
            'army_corp_id' => $artilleria->id,
            'quarter_id' => $cuartel2->id,
            'company_id' => $combate->id
        ]);

        $soldier3 = Soldier::create([
            'nombre' => 'Andres',
            'apellido' => 'Gomez',
            'grado' => 'soldado regular',
            'army_corp_id' => $caballeria->id,
            'quarter_id' => $cuartel3->id,
            'company_id' => $sanidad->id
        ]);


        $soldier4 = Soldier::create([
            'nombre' => 'Luis',
            'apellido' => 'Martinez',
            'grado' => 'soldado bachiller',
            'army_corp_id' => $infanteria->id,
            'quarter_id' => $cuartel1->id,
            'company_id' => $logistica->id
        ]);



        // Edwin hace Guardia y Patrullaje
        $soldier1->services()->attach([$guardia->id, $patrullaje->id]);

        // Carlos hace Patrullaje y Cocina
        $soldier2->services()->attach([$patrullaje->id, $cocina->id]);

        // Andres hace Enfermería únicamente
        $soldier3->services()->attach([$enfermeria->id]);

        // Luis hace Guardia, Patrullaje y Cocina
        $soldier4->services()->attach([$guardia->id, $patrullaje->id, $cocina->id]);
    }
}
