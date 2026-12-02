<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departemen;

class FixSlugSeeder extends Seeder
{
    public function run(): void
    {
        $departemens = Departemen::all();

        foreach ($departemens as $d) {
            $rusak = blank($d->slug)
                || str_starts_with($d->slug, 'http')
                || str_contains($d->slug, '/')
                || str_contains($d->slug, '.');

            if ($rusak) {
                $slugLama = $d->slug;
                $d->slug = null; // kosongkan → model akan re-generate
                $d->save();
                $this->command->line("  Fixed: [{$d->nama}] '{$slugLama}' → '{$d->slug}'");
            }
        }

        $this->command->info('✅ Semua slug sudah diperbaiki.');
    }
}
