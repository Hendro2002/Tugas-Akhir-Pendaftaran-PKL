<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InstrukturSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => env('INSTRUKTUR_EMAIL', 'instruktur@pkl.local')], [
            'name' => env('INSTRUKTUR_NAME', 'Instruktur PKL'),
            'password' => env('INSTRUKTUR_PASSWORD', 'password'),
        ]);
        User::where('email', env('INSTRUKTUR_EMAIL', 'instruktur@pkl.local'))->firstOrFail()->syncRoles(['instruktur']);
    }
}
