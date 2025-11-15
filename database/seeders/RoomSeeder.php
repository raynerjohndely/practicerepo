<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Faker\Factory as Faker;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $landlordIds = DB::table('users')->where('role', 'landlord')->pluck('id');

        // Local photo placeholders
        $localPhotos = [
            public_path('images/rooms/room1.jpg'),
            public_path('images/rooms/room2.jpg'),
            public_path('images/rooms/room3.jpg'),
        ];

        foreach (range(1, 10) as $i) {

            // Pick random landlord
            $landlord = $landlordIds->random();

            // Create room
            $roomId = DB::table('rooms')->insertGetId([
                'user_id'     => $landlord,
                'name'        => $faker->word . ' Room',
                'description' => $faker->paragraph(3),
                'location'    => $faker->city,
                'price'       => $faker->numberBetween(1500, 7000),
                'type'        => $faker->randomElement(['solo', 'duo', 'squad']),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // Add 3 photos per room (copied from local folder)
            foreach (range(1, 3) as $p) {

                $source = $faker->randomElement($localPhotos);
                $filename = "rooms/" . $faker->uuid . ".jpg";

                // Copy local file into storage
                Storage::disk('public')->put($filename, file_get_contents($source));

                DB::table('room_photos')->insert([
                    'room_id'    => $roomId,
                    'path'       => $filename,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
