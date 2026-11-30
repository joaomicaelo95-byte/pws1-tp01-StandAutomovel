<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Marca;
use App\Models\Viatura;

class ViaturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = Marca::pluck('id', 'slug');

        Viatura::create([
            'marca_id' => $marcas['audi'],
            'modelo' => 'A3 Sportback 2.0 TDI',
            'combustivel' => 'Diesel',
            'quilometros' => 98000,
            'preco' => 17900,
            'data_matricula' => '2019-03-15',
            'descricao' => 'O Audi A3 Sportback combina elegância, conforto e eficiência num formato compacto. O motor 2.0 TDI oferece bons desempenhos e consumos reduzidos.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['audi'],
            'modelo' => 'A4 Avant 2.0 TDI',
            'combustivel' => 'Diesel',
            'quilometros' => 125000,
            'preco' => 22900,
            'data_matricula' => '2018-06-20',
            'descricao' => 'O Audi A4 Avant é uma carrinha que se destaca pelo espaço, conforto e qualidade de construção. É uma opção adequada para viagens longas e utilização familiar.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['audi'],
            'modelo' => 'Q3 1.5 TFSI',
            'combustivel' => 'Gasolina',
            'quilometros' => 45000,
            'preco' => 28900,
            'data_matricula' => '2021-09-10',
            'descricao' => 'O Audi Q3 é um SUV compacto que oferece uma posição de condução elevada e um interior moderno. O motor 1.5 TFSI proporciona uma condução equilibrada e confortável.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['bmw'],
            'modelo' => '118d Sport',
            'combustivel' => 'Diesel',
            'quilometros' => 87000,
            'preco' => 19500,
            'data_matricula' => '2019-05-22',
            'descricao' => 'O BMW Série 1 combina dimensões compactas com uma condução dinâmica e confortável. A versão 118d destaca-se pela eficiência do motor diesel.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['bmw'],
            'modelo' => '320d Sport Line',
            'combustivel' => 'Diesel',
            'quilometros' => 112000,
            'preco' => 24900,
            'data_matricula' => '2018-11-14',
            'descricao' => 'O BMW 320d é uma berlina que combina desempenho, conforto e eficiência. É especialmente apreciado pela sua condução desportiva e qualidade de construção.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['bmw'],
            'modelo' => 'X1 sDrive18i',
            'combustivel' => 'Gasolina',
            'quilometros' => 52000,
            'preco' => 31500,
            'data_matricula' => '2022-02-18',
            'descricao' => 'O BMW X1 é um SUV compacto que oferece versatilidade, espaço e tecnologia. A motorização a gasolina proporciona uma condução suave e agradável.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['renault'],
            'modelo' => 'Clio 1.0 TCe',
            'combustivel' => 'Gasolina',
            'quilometros' => 38000,
            'preco' => 14500,
            'data_matricula' => '2021-07-12',
            'descricao' => 'O Renault Clio é um citadino moderno, conhecido pela facilidade de condução e baixos custos de utilização. O motor 1.0 TCe oferece uma boa combinação entre desempenho e eficiência.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['renault'],
            'modelo' => 'Mégane 1.5 Blue dCi',
            'combustivel' => 'Diesel',
            'quilometros' => 105000,
            'preco' => 16900,
            'data_matricula' => '2019-10-25',
            'descricao' => 'O Renault Mégane é um familiar que se destaca pelo conforto e espaço interior. O motor 1.5 Blue dCi é conhecido pela sua eficiência em viagens longas.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['renault'],
            'modelo' => 'Captur E-Tech Hybrid',
            'combustivel' => 'Híbrido',
            'quilometros' => 29000,
            'preco' => 23900,
            'data_matricula' => '2022-08-05',
            'descricao' => 'O Renault Captur E-Tech é um SUV compacto com tecnologia híbrida que ajuda a reduzir os consumos. Oferece uma posição de condução elevada e um interior versátil.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['toyota'],
            'modelo' => 'Yaris 1.5 Hybrid',
            'combustivel' => 'Híbrido',
            'quilometros' => 42000,
            'preco' => 18900,
            'data_matricula' => '2021-04-16',
            'descricao' => 'O Toyota Yaris Hybrid é um citadino eficiente e prático, especialmente indicado para utilização urbana. A tecnologia híbrida permite reduzir os consumos e as emissões.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['toyota'],
            'modelo' => 'Corolla 1.8 Hybrid',
            'combustivel' => 'Híbrido',
            'quilometros' => 61000,
            'preco' => 23900,
            'data_matricula' => '2020-12-03',
            'descricao' => 'O Toyota Corolla é um familiar reconhecido pela fiabilidade e eficiência. A motorização híbrida oferece uma condução confortável e consumos reduzidos.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['toyota'],
            'modelo' => 'C-HR 2.0 Hybrid',
            'combustivel' => 'Híbrido',
            'quilometros' => 33000,
            'preco' => 29900,
            'data_matricula' => '2022-05-19',
            'descricao' => 'O Toyota C-HR destaca-se pelo design moderno e pela posição de condução elevada. O sistema híbrido combina eficiência com uma condução suave e silenciosa.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['tesla'],
            'modelo' => 'Model 3 Standard Range Plus',
            'combustivel' => 'Elétrico',
            'quilometros' => 55000,
            'preco' => 26900,
            'data_matricula' => '2020-09-21',
            'descricao' => 'O Tesla Model 3 é uma berlina totalmente elétrica que combina tecnologia, desempenho e autonomia. Destaca-se pelo interior minimalista e pelos sistemas digitais integrados.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['tesla'],
            'modelo' => 'Model Y Long Range',
            'combustivel' => 'Elétrico',
            'quilometros' => 27000,
            'preco' => 39900,
            'data_matricula' => '2022-11-08',
            'descricao' => 'O Tesla Model Y é um SUV elétrico que oferece bastante espaço interior e uma bagageira generosa. A versão Long Range privilegia a autonomia e o conforto em viagens longas.',
        ]);

        Viatura::create([
            'marca_id' => $marcas['tesla'],
            'modelo' => 'Model S 100D',
            'combustivel' => 'Elétrico',
            'quilometros' => 89000,
            'preco' => 45900,
            'data_matricula' => '2018-04-27',
            'descricao' => 'O Tesla Model S é uma berlina elétrica de segmento premium, conhecida pelo desempenho e elevada autonomia. Oferece um interior tecnológico e uma experiência de condução silenciosa.',
        ]);
    }
}
