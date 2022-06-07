<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'external_id' => 'factory_' . uniqid(),
            'assigned_at' => $this->faker->dateTimeThisMonth(),
            'completed_by' => 2,
            'client_name' => $this->faker->name(),
            'client_email' => $this->faker->email(),
            'status' => Order::STATUS['COMPLETE'],
            'receipt' => uniqid(),
            'employee_id' => 2,
            'merchant_id' => 7,
            'product_id' => rand(3, 9),
            'price' => rand(3000, 10000),
            'cost' => rand(2000, 5000),
            'client_id' => uniqid(),
            'service_user_id' => uniqid(),
            'price_proportion' => 1,
            'notification_url' => 'https://google.com',
            'notify' => 0,
            'completed_at' => $this->faker->dateTimeThisMonth(),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

}
