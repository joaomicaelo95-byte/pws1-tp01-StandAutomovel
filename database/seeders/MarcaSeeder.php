<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Marca;

class MarcaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Marca::create([
            'nome' => 'Audi',
            'slug' => 'audi',
            'pais' => 'Alemanha',
            'descricao' => 'A Audi é uma marca alemã reconhecida pelos seus automóveis de luxo, design moderno e tecnologia avançada. Destaca-se pela combinação entre elegância, conforto e desempenho.',
        ]);

        Marca::create([
            'nome' => 'BMW',
            'slug' => 'bmw',
            'pais' => 'Alemanha',
            'descricao' => 'A BMW é uma marca alemã reconhecida pelos seus automóveis desportivos, elegantes e tecnologicamente avançados. Destaca-se pela combinação entre desempenho, conforto e prazer de condução.',
        ]);

        Marca::create([
            'nome' => 'Renault',
            'slug' => 'renault',
            'pais' => 'França',
            'descricao' => 'A Renault é uma marca francesa com uma longa história na indústria automóvel. É conhecida pelos seus veículos práticos, acessíveis e pela aposta crescente na mobilidade elétrica.',
        ]);

        Marca::create([
            'nome' => 'Toyota',
            'slug' => 'toyota',
            'pais' => 'Japão',
            'descricao' => 'A Toyota é uma marca japonesa reconhecida mundialmente pela fiabilidade, eficiência e durabilidade dos seus automóveis. Foi também pioneira na popularização dos veículos híbridos.',
        ]);

        Marca::create([
            'nome' => 'Tesla',
            'slug' => 'tesla',
            'pais' => 'Estados Unidos',
            'descricao' => 'A Tesla é uma marca norte-americana especializada em veículos elétricos e tecnologia automóvel. Destaca-se pela inovação, autonomia das baterias e desenvolvimento de sistemas de condução assistida.',
        ]);
    }
}
