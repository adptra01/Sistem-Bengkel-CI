<?php
namespace App\Database\Factories;

use Faker\Factory;

class CustomerFactory
{
    public static function make(array $overrides = []): array
    {
        $faker = Factory::create('id_ID');
        return array_merge([
            'name' => $faker->name(),
            'phone' => $faker->phoneNumber(),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], $overrides);
    }
}
