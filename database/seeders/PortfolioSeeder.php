<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        $portfolios = [
            // 1. KATEGORI CLASSIC
            //proyek 1
            [
                'title' => 'Classic House 1',
                'category' => 'classic',
                'image' => 'classic/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 1,
            ],
            [
                'title' => 'Classic House 1 - Samping Kanan',
                'category' => 'classic',
                'image' => 'classic/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 1,
            ],
            [
                'title' => 'Classic House 1 - Samping Kiri',
                'category' => 'classic',
                'image' => 'classic/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 1,
            ],
            //proyek 2
            [
                'title' => 'Classic House 2',
                'category' => 'classic',
                'image' => 'classic/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 2,
            ],
            [
                'title' => 'Classic House 2 - Tanpa Pagar',
                'category' => 'classic',
                'image' => 'classic/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 2,
            ],
            [
                'title' => 'Classic House 2 - Samping Kiri',
                'category' => 'classic',
                'image' => 'classic/2c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 2,
            ],
            [
                'title' => 'Classic House 2 - Samping Kanan',
                'category' => 'classic',
                'image' => 'classic/2e.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 2,
            ],
            [
                'title' => 'Classic House 2 - Teras',
                'category' => 'classic',
                'image' => 'classic/2d.jpeg',
                'harga' => 'Rp 2 Miliar',
                'project_id' => 2,
            ],

            // 2. KATEGORI CLASSIC MEDITERRANEAN
            //proyek 1
            [
                'title' => 'Mediterranean 1',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Samping Kiri',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Teras',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Tanpa Pagar',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1d.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Tampak Atas',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1e.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Atas Kiri',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1f.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Teras 2',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1g.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            [
                'title' => 'Mediterranean 1 - Samping Kiri 2',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/1h.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 3,
            ],
            //proyek 2
            [
                'title' => 'Mediterranean 2',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 4,
            ],
            [
                'title' => 'Mediterranean 2 - Samping Kanan',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 4,
            ],
            [
                'title' => 'Mediterranean 2 - Samping Kiri',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/2c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 4,
            ],
            //proyek 3
            [
                'title' => 'Mediterranean 3',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/3.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 5,
            ],
            [
                'title' => 'Mediterranean 3 - Samping Kanan',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/3b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 5,
            ],
            [
                'title' => 'Mediterranean 3 - Samping Kanan 2',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/3e.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 5,
            ],
            [
                'title' => 'Mediterranean 3 - Samping Kiri',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/3c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 5,
            ],
            [
                'title' => 'Mediterranean 3 - Samping Kiri 2',
                'category' => 'classic-mediterranean',
                'image' => 'classic-mediterranean/3d.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 5,
            ],

            // 3. KATEGORI CLASSIC MODERN
            //proyek 1
            [
                'title' => 'Classic Modern 1',
                'category' => 'classic-modern',
                'image' => 'classic-modern/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 6,
            ],
            [
                'title' => 'Classic Modern 1 - Tampak Depan',
                'category' => 'classic-modern',
                'image' => 'classic-modern/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 6,
            ],
            [
                'title' => 'Classic Modern 1 - Samping Kanan',
                'category' => 'classic-modern',
                'image' => 'classic-modern/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 6,
            ],
            [
                'title' => 'Classic Modern 1 - Samping Kanan 2',
                'category' => 'classic-modern',
                'image' => 'classic-modern/1d.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 6,
            ],
            [
                'title' => 'Classic Modern 1 - Tampak Depan Siang',
                'category' => 'classic-modern',
                'image' => 'classic-modern/1e.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 6,
            ],
            //proyek 2
            [
                'title' => 'Classic Modern 2',
                'category' => 'classic-modern',
                'image' => 'classic-modern/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 7,
            ],
            [
                'title' => 'Classic Modern 2 - Samping Kanan',
                'category' => 'classic-modern',
                'image' => 'classic-modern/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 7,
            ],
            [
                'title' => 'Classic Modern 2 - Samping Kiri',
                'category' => 'classic-modern',
                'image' => 'classic-modern/2c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 7,
            ],

            //proyek 3

            [
                'title' => 'Classic Modern 3',
                'category' => 'classic-modern',
                'image' => 'classic-modern/3.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 8,
            ],
            [
                'title' => 'Classic Modern 3 - Samping Kanan',
                'category' => 'classic-modern',
                'image' => 'classic-modern/3b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 8,
            ],
            [
                'title' => 'Classic Modern 3 - Samping Kiri',
                'category' => 'classic-modern',
                'image' => 'classic-modern/3c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 8,
            ],

            // 4. KATEGORI KAFE
            //proyek 1
            [
                'title' => 'Kafe 1',
                'category' => 'kafe',
                'image' => 'kafe/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 9,
            ],
            [
                'title' => 'Kafe 1 - Samping Kanan',
                'category' => 'kafe',
                'image' => 'kafe/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 9,
            ],
            [
                'title' => 'Kafe 1 - Samping Kiri',
                'category' => 'kafe',
                'image' => 'kafe/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 9,
            ],
            //proyek 2
            [
                'title' => 'Kafe 2',
                'category' => 'kafe',
                'image' => 'kafe/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 10,
            ],
             [
                'title' => 'Kafe 2 - Samping Kanan',
                'category' => 'kafe',
                'image' => 'kafe/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 10,
            ],

            // 5. KATEGORI KOSTAN
            [
                'title' => 'Kostan 1',
                'category' => 'kostan',
                'image' => 'kostan/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 11,
            ],
            [
                'title' => 'Kostan 1 - Samping Kanan',
                'category' => 'kostan',
                'image' => 'kostan/1d.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 11,
            ],
            [
                'title' => 'Kostan 1 - Samping Kiri',
                'category' => 'kostan',
                'image' => 'kostan/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 11,
            ],

            // 6. KATEGORI MASJID
            //proyek 1
            [
                'title' => 'Masjid 1',
                'category' => 'masjid',
                'image' => 'masjid/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 12,
            ],
            [
                'title' => 'Masjid 1 - Samping Kanan',
                'category' => 'masjid',
                'image' => 'masjid/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 12,
            ],
            [
                'title' => 'Masjid 1 - Samping Kiri',
                'category' => 'masjid',
                'image' => 'masjid/1c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 12,
            ],
            //proyek 2
            [
                'title' => 'Masjid 2',
                'category' => 'masjid',
                'image' => 'masjid/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 13,
            ],
            [
                'title' => 'Masjid 2 - Samping Kiri',
                'category' => 'masjid',
                'image' => 'masjid/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 13,
            ],
            [
                'title' => 'Masjid 2 - Samping Kanan',
                'category' => 'masjid',
                'image' => 'masjid/2c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 13,
            ],
            //proyek 3
            [
                'title' => 'Masjid 3',
                'category' => 'masjid',
                'image' => 'masjid/3.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 14,
            ],
            [
                'title' => 'Masjid 3 - Samping Kanan',
                'category' => 'masjid',
                'image' => 'masjid/3a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 14,
            ],
            [
                'title' => 'Masjid 3 - Samping Kiri',
                'category' => 'masjid',
                'image' => 'masjid/3b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 14,
            ],

            // 7. KATEGORI MINIMALIST MODERN
            //proyek 1
            [
                'title' => 'Minimalist Modern 1A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/1a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 15,
            ],
            [
                'title' => 'Minimalist Modern 1B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 15,
            ],
            //proyek 2
            [
                'title' => 'Minimalist Modern 2A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/2a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 16,
            ],
             [
                'title' => 'Minimalist Modern 2B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 16,
            ],
            //proyek 3
            [
                'title' => 'Minimalist Modern 3A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/3a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 17,
            ],
        //proyek 4
            [
                'title' => 'Minimalist Modern 4A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/4a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 18,
            ],
             [
                'title' => 'Minimalist Modern 4B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/4b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 18,
            ],
            //proyek 5
             [
                'title' => 'Minimalist Modern 5A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/5a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 19,
            ],
             [
                'title' => 'Minimalist Modern 5B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/5b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 19,
            ],
            //proyek 6
             [
                'title' => 'Minimalist Modern 6A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/6a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 20,
            ],
            //proyek 7
             [
                'title' => 'Minimalist Modern 7A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/7a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 21,
            ],
             [
                'title' => 'Minimalist Modern 7B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/7b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 21,
            ],
            //proyek 8
             [
                'title' => 'Minimalist Modern 8A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/8a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 22,
            ],
             [
                'title' => 'Minimalist Modern 8B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/8b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 22,
            ],
            //proyek 9
             [
                'title' => 'Minimalist Modern 9A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/9a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 23,
            ],
             [
                'title' => 'Minimalist Modern 9B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/9b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 23,
            ],
            //proyek 10
             [
                'title' => 'Minimalist Modern 10A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/10a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 24,
            ],
            //proyek 11
             [
                'title' => 'Minimalist Modern 11A',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/11a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 25,
            ],
             [
                'title' => 'Minimalist Modern 11B',
                'category' => 'minimalist-modern',
                'image' => 'minimalist-modern/11b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 25,
            ],

            // 8. KATEGORI SKANDINAVIAN
            //proyek 1
            [
                'title' => 'Skandinavian 1',
                'category' => 'skandinavian',
                'image' => 'skandinavian/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 26,
            ],
            [
                'title' => 'Skandinavian 1 - Side View',
                'category' => 'skandinavian',
                'image' => 'skandinavian/1b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 26,
            ],
            //proyek 2
            [
                'title' => 'Skandinavian 2',
                'category' => 'skandinavian',
                'image' => 'skandinavian/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 27,
            ],
            [
                'title' => 'Skandinavian 2 - Side View',
                'category' => 'skandinavian',
                'image' => 'skandinavian/2b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 27,
            ],
            [
                'title' => 'Skandinavian 2 - Side View 2',
                'category' => 'skandinavian',
                'image' => 'skandinavian/2c.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 27,
            ],
            //proyek 3
            [
                'title' => 'Skandinavian 3',
                'category' => 'skandinavian',
                'image' => 'skandinavian/3.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 28,
            ],
            [
                'title' => 'Skandinavian 3 - Side View',
                'category' => 'skandinavian',
                'image' => 'skandinavian/3b.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 28,
            ],
            //proyek 4
            [
                'title' => 'Skandinavian 4',
                'category' => 'skandinavian',
                'image' => 'skandinavian/4.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 29,
            ],
            [
                'title' => 'Skandinavian 4 - Side View',
                'category' => 'skandinavian',
                'image' => 'skandinavian/4a.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 29,
            ],
            // 9. KATEGORI TROPIS MODERN
            [
                'title' => 'Tropis Modern ',
                'category' => 'tropis-modern',
                'image' => 'tropis-modern/1.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 30,
            ],
            [
                'title' => 'Tropis Modern  - Side View',
                'category' => 'tropis-modern',
                'image' => 'tropis-modern/2.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2024,
                'project_id' => 30,
            ],
            [
                'title' => 'Tropis Modern - Side View 2',
                'category' => 'tropis-modern',
                'image' => 'tropis-modern/3.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 30,
            ],
            [
                'title' => 'Tropis Modern - Side View 3',
                'category' => 'tropis-modern',
                'image' => 'tropis-modern/4.jpeg',
                'harga' => 'Rp 2 Miliar',
                'year' => 2023,
                'project_id' => 30,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }
    }
}
