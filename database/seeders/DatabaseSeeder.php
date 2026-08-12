<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Morada;
use App\Models\Posto;
use App\Models\Pessoa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('pt_BR');

        // Criar 18 moradas
        for ($i = 0; $i < 18; $i++) {
            Morada::create([
                'pais' => 'Angola',
                'provincia' => $faker->state,
                'municipio' => $faker->city,
                'bairro' => $faker->streetName,
                'rua' => $faker->streetAddress,
                'desc' => $faker->sentence,
            ]);
        }

        $moradaIds = Morada::pluck('id');

        // Criar 18 postos vinculados a moradas
        for ($i = 0; $i < 18; $i++) {
            Posto::create([
                'nome' => 'Posto ' . ($i + 1),
                'id_morada' => $moradaIds->random(),
                'latitude' => $faker->latitude(-8.9, -8.5),
                'longitude' => $faker->longitude(13.0, 13.5),
                'tipo' => collect(['Rodoviário', 'Aéreo', 'Marítimo'])->random(),
                'estado' => collect(['Ativo', 'Inativo'])->random(),
                'desc' => $faker->sentence,
            ]);
        }

        $postoIds = Posto::pluck('id');

        // 👤 3️⃣ Criar 18 pessoas vinculadas a moradas
        for ($i = 0; $i < 18; $i++) {
            Pessoa::create([
                'nome' => $faker->name,
                'n_doc' => strtoupper($faker->bothify('??########')),
                'tipo_doc' => collect(['BI', 'Passaporte'])->random(),
                'sexo' => collect(['Masculino', 'Feminino'])->random(),
                'data_nascimento' => $faker->date(),
                'nacionalidade' => 'Angolana',
                'profissao' => $faker->jobTitle,
                'id_morada' => $moradaIds->random(), // igual ao teu campo
                'foto' => null,
                'desc' => 'não',
            ]);
        }

        $pessoaIds = Pessoa::pluck('id');

        // 👥 4️⃣ Criar 18 usuários ligados a postos e pessoas
        for ($i = 0; $i < 18; $i++) {
            User::create([
                'nip' => strtoupper($faker->bothify('NIP###??')),
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('l1245678'), // senha padrão
                'role' => collect(['Admin', 'Operador', 'Fiscal'])->random(),
                'estado' => collect(['Ativo', 'Inativo'])->random(),
                'posto_id' => $postoIds->random(),
                'pessoa_id' => $pessoaIds->random(),
                'profile_photo_path' => null,
            ]);
        }

        $this->command->info(' Seeder completo: 18 Moradas, 18 Postos, 18 Pessoas, 18 Usuários criados!');
    }
}

/*
namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        $this->call([
            PostosEUsuariosSeeder::class,
        ]);
    }
}



*/