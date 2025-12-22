<?php

namespace Database\Seeders;

use App\Models\Form;
use Illuminate\Database\Seeder;

class FormsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Form::create([
            'name' => 'Survei Berkala Bulanan Perpustakaan Kota Kediri',
            'path' => 'periodic',
            'description' => 'Form survei untuk pendataan koleksi, pemanfaatan, dan pemustakaan perpustakaan di Kota Kediri.',
            'is_active' => 1,
        ]);
    }
}
