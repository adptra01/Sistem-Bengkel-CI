<?php
namespace App\Database\Factories;

use Faker\Factory;

class PartFactory
{
    public static function make(array $overrides = []): array
    {
        $faker = Factory::create('id_ID');
        return array_merge([
            'name' => $faker->randomElement(['Filter Udara','Kampas Kopling','Oli Gardan','Bohlam','Relay']) . ' ' . $faker->numerify('##'),
            'sku' => strtoupper($faker->bothify('PRT-###')),
            'description' => $faker->sentence(),
            'sell_price' => $faker->numberBetween(20000, 500000),
            'stock_qty' => $faker->numberBetween(0, 30),
            'min_stock' => $faker->numberBetween(1, 5),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], $overrides);
    }
}
