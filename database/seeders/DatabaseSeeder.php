<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
        ]);

        $participant = User::query()->updateOrCreate(
            ['email' => 'participant@eventra.local'],
            [
                'name' => 'Participant Uji',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $participantRole = Role::query()->where('slug', 'participant')->first();

        if ($participantRole) {
            $participant->roles()->syncWithoutDetaching([$participantRole->id]);
        }

        $sampleCategories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'description' => 'Acara teknologi, inovasi, dan pengembangan digital.'],
            ['name' => 'Bisnis', 'slug' => 'bisnis', 'description' => 'Konferensi bisnis, kewirausahaan, dan profesional.'],
            ['name' => 'Seni', 'slug' => 'seni', 'description' => 'Pameran seni, pertunjukan, dan kreativitas.'],
            ['name' => 'Musik', 'slug' => 'musik', 'description' => 'Konser, festival, dan acara musik.'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Turnamen, perlombaan, dan aktivitas fisik.'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'description' => 'Workshop, seminar, dan pelatihan belajar.'],
            ['name' => 'Komunitas', 'slug' => 'komunitas', 'description' => 'Pertemuan komunitas dan kegiatan sosial.'],
            ['name' => 'Kuliner', 'slug' => 'kuliner', 'description' => 'Festival makanan, kelas memasak, dan kuliner.'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'description' => 'Kesehatan, kebugaran, dan gaya hidup.'],
            ['name' => 'Literasi', 'slug' => 'literasi', 'description' => 'Buku, menulis, sastra, dan diskusi literasi.'],
        ];

        $categories = [];

        foreach ($sampleCategories as $categoryData) {
            $categories[$categoryData['slug']] = Category::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData + ['is_active' => true],
            );
        }

        $adminEmail = env('ADMIN_EMAIL');

        if (is_string($adminEmail)) {
            $admin = User::query()->where('email', $adminEmail)->first();

            if ($admin) {
                $events = [
                    [
                        'slug' => 'eventra-tech-summit',
                        'title' => 'EVENTRA Tech Summit',
                        'category_slug' => 'teknologi',
                        'location' => 'Jakarta Convention Center',
                        'capacity' => 300,
                        'offset_weeks' => 2,
                        'description' => 'Acara teknologi untuk berbagi inspirasi, praktik terbaik, dan inovasi digital.',
                    ],
                    [
                        'slug' => 'jakarta-creative-business',
                        'title' => 'Jakarta Creative Business Forum',
                        'category_slug' => 'bisnis',
                        'location' => 'The Ritz-Carlton Ballroom, Jakarta',
                        'capacity' => 180,
                        'offset_weeks' => 3,
                        'description' => 'Forum pertumbuhan bisnis kreatif dan pengembangan jaringan profesional.',
                    ],
                    [
                        'slug' => 'nusantara-music-festival',
                        'title' => 'Nusantara Music Festival',
                        'category_slug' => 'musik',
                        'location' => 'GBK Outdoor Area, Jakarta',
                        'capacity' => 800,
                        'offset_weeks' => 4,
                        'description' => 'Festival musik yang menghadirkan musisi lintas genre dari seluruh Nusantara.',
                    ],
                    [
                        'slug' => 'bandung-art-exhibition',
                        'title' => 'Bandung Contemporary Art Exhibition',
                        'category_slug' => 'seni',
                        'location' => 'Gedung Kesenian Bandung',
                        'capacity' => 220,
                        'offset_weeks' => 5,
                        'description' => 'Pameran seni kontemporer dari seniman Indonesia yang inspiratif.',
                    ],
                    [
                        'slug' => 'indonesia-health-fitness-day',
                        'title' => 'Indonesia Health & Fitness Day',
                        'category_slug' => 'kesehatan',
                        'location' => 'Taman Menteng, Jakarta',
                        'capacity' => 450,
                        'offset_weeks' => 6,
                        'description' => 'Kegiatan kebugaran, edukasi kesehatan, dan gaya hidup aktif untuk semua usia.',
                    ],
                    [
                        'slug' => 'surabaya-running-festival',
                        'title' => 'Surabaya Running Festival',
                        'category_slug' => 'olahraga',
                        'location' => 'Taman Bungkul, Surabaya',
                        'capacity' => 600,
                        'offset_weeks' => 7,
                        'description' => 'Ajang lari santai dan kompetisi lari terbuka untuk komunitas olahraga Surabaya.',
                    ],
                    [
                        'slug' => 'digital-learning-workshop',
                        'title' => 'Digital Learning Workshop',
                        'category_slug' => 'pendidikan',
                        'location' => 'Universitas Indonesia, Depok',
                        'capacity' => 160,
                        'offset_weeks' => 8,
                        'description' => 'Workshop pembelajaran digital untuk pendidik, mahasiswa, dan profesional.',
                    ],
                    [
                        'slug' => 'indonesian-book-literacy-fest',
                        'title' => 'Indonesian Book & Literacy Fest',
                        'category_slug' => 'literasi',
                        'location' => 'Perpustakaan Nasional, Jakarta',
                        'capacity' => 350,
                        'offset_weeks' => 9,
                        'description' => 'Festival buku, diskusi sastra, temu penulis, dan peluncuran karya baru.',
                    ],
                    [
                        'slug' => 'jakarta-community-day',
                        'title' => 'Jakarta Community Day',
                        'category_slug' => 'komunitas',
                        'location' => 'RPTRA Taman Sari, Jakarta',
                        'capacity' => 250,
                        'offset_weeks' => 10,
                        'description' => 'Pertemuan komunitas untuk berbagi program sosial dan membangun kolaborasi lokal.',
                    ],
                    [
                        'slug' => 'nusantara-food-festival',
                        'title' => 'Nusantara Food Festival',
                        'category_slug' => 'kuliner',
                        'location' => 'ICE BSD, Tangerang',
                        'capacity' => 700,
                        'offset_weeks' => 11,
                        'description' => 'Festival kuliner Nusantara dengan UMKM, demo masak, dan pengalaman rasa daerah.',
                    ],
                    [
                        'slug' => 'startup-pitch-battle',
                        'title' => 'Startup Pitch Battle',
                        'category_slug' => 'bisnis',
                        'location' => 'Smesco Indonesia, Jakarta',
                        'capacity' => 200,
                        'offset_weeks' => 12,
                        'description' => 'Kompetisi presentasi startup bagi founder untuk bertemu investor dan mentor.',
                    ],
                    [
                        'slug' => 'ai-creative-conference',
                        'title' => 'AI Creative Conference',
                        'category_slug' => 'teknologi',
                        'location' => 'Binus Convention Hall, Jakarta',
                        'capacity' => 320,
                        'offset_weeks' => 13,
                        'description' => 'Konferensi kecerdasan buatan untuk kreator, developer, dan pelaku industri kreatif.',
                    ],
                    [
                        'slug' => 'jazz-on-the-park',
                        'title' => 'Jazz on the Park',
                        'category_slug' => 'musik',
                        'location' => 'Taman Suropati, Jakarta',
                        'capacity' => 500,
                        'offset_weeks' => 14,
                        'description' => 'Pertunjukan jazz terbuka dengan musisi lokal dan suasana taman yang intim.',
                    ],
                    [
                        'slug' => 'yoga-mindfulness-retreat',
                        'title' => 'Yoga & Mindfulness Retreat',
                        'category_slug' => 'kesehatan',
                        'location' => 'The Westin Resort, Nusa Dua',
                        'capacity' => 120,
                        'offset_weeks' => 16,
                        'description' => 'Retreat yoga, meditasi, dan mindfulness untuk istirahat serta pemulihan mental.',
                    ],
                    [
                        'slug' => 'bali-design-craft-market',
                        'title' => 'Bali Design & Craft Market',
                        'category_slug' => 'seni',
                        'location' => 'Arena PRATAMA, Bali',
                        'capacity' => 400,
                        'offset_weeks' => 17,
                        'description' => 'Pasar desain dan kerajinan kreatif yang menampilkan karya desainer serta pengrajin lokal Bali.',
                    ],
                ];

                foreach ($events as $eventData) {
                    $startsAt = now()->addWeeks($eventData['offset_weeks'])->startOfHour();

                    Event::query()->updateOrCreate(
                        ['slug' => $eventData['slug']],
                        [
                            'organizer_id' => $admin->id,
                            'category_id' => $categories[$eventData['category_slug']]->id,
                            'title' => $eventData['title'],
                            'description' => $eventData['description'],
                            'location' => $eventData['location'],
                            'capacity' => $eventData['capacity'],
                            'starts_at' => $startsAt,
                            'ends_at' => (clone $startsAt)->addHours(6),
                            'registration_opens_at' => now(),
                            'registration_closes_at' => (clone $startsAt)->subDay(),
                            'is_published' => true,
                        ],
                    );
                }
            }
        }
    }
}
