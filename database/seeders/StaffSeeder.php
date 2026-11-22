<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['name' => 'Mahmud Bakale', 'role' => 'General Manager', 'department' => 'Executive', 'email' => 'mahmud@noblechalets.ch', 'phone' => '+41 27 000 0001', 'shift' => '08:00 – 18:00', 'location' => 'Resort HQ', 'rating' => 5, 'status' => 'active'],
            ['name' => 'Jean-Pierre Laurent', 'role' => 'Head Executive Chef', 'department' => 'Culinary', 'email' => 'j.laurent@noblechalets.ch', 'phone' => '+41 27 000 0002', 'shift' => '12:00 – 22:00', 'location' => 'Matterhorn Kitchen', 'rating' => 5, 'status' => 'active'],
            ['name' => 'Stefan Keller', 'role' => 'HVAC & Facilities Lead', 'department' => 'Maintenance', 'email' => 's.keller@noblechalets.ch', 'phone' => '+41 27 000 0003', 'shift' => '07:00 – 15:00', 'location' => 'Penthouse 201 Spa', 'rating' => 4, 'status' => 'on_task'],
            ['name' => 'Amélie Chavet', 'role' => 'Head Concierge', 'department' => 'Front Desk', 'email' => 'a.chavet@noblechalets.ch', 'phone' => '+41 27 000 0004', 'shift' => '08:00 – 18:00', 'location' => 'Main Lobby', 'rating' => 5, 'status' => 'active'],
            ['name' => 'Olga Marchetti', 'role' => 'Senior Housekeeper', 'department' => 'Housekeeping', 'email' => 'o.marchetti@noblechalets.ch', 'phone' => '+41 27 000 0005', 'shift' => '06:00 – 14:00', 'location' => 'Chalets 101-106', 'rating' => 4, 'status' => 'active'],
            ['name' => 'David Miller', 'role' => 'AV & Systems Tech', 'department' => 'Maintenance', 'email' => 'd.miller@noblechalets.ch', 'phone' => '+41 27 000 0006', 'shift' => '09:00 – 17:00', 'location' => 'Chalet 104 Cinema', 'rating' => 3, 'status' => 'on_task'],
            ['name' => 'Felix Wagner', 'role' => 'Ski Guide & Instructor', 'department' => 'Activities', 'email' => 'f.wagner@noblechalets.ch', 'phone' => '+41 27 000 0007', 'shift' => '07:30 – 16:00', 'location' => 'Zermatt Slopes', 'rating' => 5, 'status' => 'active'],
            ['name' => 'Charlotte Noir', 'role' => 'Spa & Wellness Manager', 'department' => 'Wellness', 'email' => 'c.noir@noblechalets.ch', 'phone' => '+41 27 000 0008', 'shift' => '10:00 – 20:00', 'location' => 'Verbier Spa Suite', 'rating' => 5, 'status' => 'active'],
            ['name' => 'Roberto Bianchi', 'role' => 'Night Security', 'department' => 'Security', 'email' => 'r.bianchi@noblechalets.ch', 'phone' => '+41 27 000 0009', 'shift' => '22:00 – 06:00', 'location' => 'All Chalets', 'rating' => 4, 'status' => 'off_shift'],
        ];

        foreach ($staff as $member) {
            Staff::updateOrCreate(
                ['email' => $member['email']],
                $member
            );
        }
    }
}
