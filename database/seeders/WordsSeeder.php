<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Word;

class WordsSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/diccionari.json');

        if (!file_exists($path)) {
            $this->command->error('No s’ha trobat diccionari.json');
            return;
        }

        $json = json_decode(file_get_contents($path), true);

        foreach ($json as $length => $words) {
            foreach ($words as $word) {
                Word::firstOrCreate([
                    'word' => mb_strtolower($word),
                ], [
                    'length' => (int)$length,
                    'language' => 'es',
                ]);
            }
        }

        $this->command->info('Diccionari carregat correctament!');
    }
}