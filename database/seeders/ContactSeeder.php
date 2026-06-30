<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Contact::create([
            'name' => 'Ahmed Benali',
            'email' => 'ahmed@example.com',
            'phone' => '0612345678'
            
        ]);

        Contact::create([
            'name' => 'bilal khaidoume',
            'email' => 'bilal@example.com',
            'phone' => '0624998766'
            
        ]);

        Contact::create([
            'name' => 'yousef ait abbou',
            'email' => 'yousef@example.com',
            'phone' => '0633095540'
            
        ]);
    }
}
