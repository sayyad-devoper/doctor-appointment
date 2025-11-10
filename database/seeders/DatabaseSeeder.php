<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Models\Service;
use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Create Admin user
        User::factory()->create([
            'email' => 'admin@doctor.com',
            'role' => 'admin',
        ]);

        // Create 10 patient users
        $patients = User::factory(10)->create([
            'role' => 'patient',
        ]);

        // Create 1 review from each patient user
        $patients->each(function ($patient) {
            $patient->reviews()->create([
                'rating' => rand(1, 5),
                'message' => fake()->paragraph(),
            ]);
        });

        // Create dental doctor services
        $services = [
            [
                'name' => 'Teeth Cleaning',
                'description' => 'Professional dental cleaning to remove plaque and tartar.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            ],
            [
                'name' => 'Dental Fillings',
                'description' => 'Restore decayed teeth with composite or amalgam fillings.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            ],
            [
                'name' => 'Root Canal Treatment',
                'description' => 'Treat infected or damaged tooth pulp to save the natural tooth.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1468&q=80',
            ],
            [
                'name' => 'Teeth Whitening',
                'description' => 'Professional teeth whitening for a brighter smile.',
                'image' => 'https://images.unsplash.com/photo-1581585099217-1c7a0e0c4f4b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            ],
            [
                'name' => 'Dental Implants',
                'description' => 'Replace missing teeth with permanent, natural-looking implants.',
                'image' => 'https://images.unsplash.com/photo-1601451124153-c31d5e0a4c5e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create 5 videos with actual YouTube URLs related to dental doctors
        $youtubeUrls = [
            'https://www.youtube.com/watch?v=Kq65lY7-4r0',
            'https://www.youtube.com/watch?v=9Wv9jrk-gXc',
            'https://www.youtube.com/watch?v=aZzVxdNUepM',
            'https://www.youtube.com/watch?v=Xj_tVs8K7WM',
            'https://www.youtube.com/watch?v=Oj2OVgCqZ_U',
        ];

        $dentalVideoTitles = [
            'Dental Hygiene Tips from a Professional',
            'Understanding Root Canal Treatment',
            'The Importance of Regular Dental Check-ups',
            'Teeth Whitening: What You Need to Know',
            'Dental Implants Explained by an Expert',
        ];

        foreach ($youtubeUrls as $index => $url) {
            Video::create([
                'name' => $dentalVideoTitles[$index],
                'url' => $url,
                'thumbnail' => 'https://img.youtube.com/vi/' . explode('v=', $url)[1] . '/0.jpg',
                'description' => fake()->paragraph(),
                'status' => true,

                'views' => fake()->numberBetween(100, 10000),
                'likes' => fake()->numberBetween(10, 1000),
                'dislikes' => fake()->numberBetween(0, 100),
            ]);
        }

        $services = Service::all();

        // Seed appointments for each patient user
        $patients->each(function ($patient) use ($services) {
            $appointmentCount = rand(1, 3);
            for ($i = 0; $i < $appointmentCount; $i++) {
                $patient->appointments()->create([
                    'service_id' => $services->random()->id,
                    'date' => fake()->date(),
                    'time' => fake()->time(),
                    'status' => fake()->randomElement([
                        AppointmentStatus::New->value,
                        AppointmentStatus::Scheduled->value,
                        AppointmentStatus::Completed->value
                    ]),
                ]);
            }
        });
    }
}
