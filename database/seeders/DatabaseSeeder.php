<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['number'=>'101','type'=>'Standard Queen','capacity'=>2,'price'=>150,'description'=>'A cosy and practical room with a queen bed, private bathroom and essential amenities.','status'=>'Available'],
            ['number'=>'205','type'=>'Deluxe King','capacity'=>2,'price'=>250,'description'=>'A spacious room with a king bed, relaxing lounge corner and a calm modern interior.','status'=>'Available'],
            ['number'=>'301','type'=>'Family Room','capacity'=>4,'price'=>350,'description'=>'Comfortable family accommodation with extra space for a relaxing group stay.','status'=>'Available'],
            ['number'=>'401','type'=>'Executive Suite','capacity'=>3,'price'=>480,'description'=>'An elegant suite with a separate sitting area and upgraded room amenities.','status'=>'Available'],
            ['number'=>'102','type'=>'Standard Twin','capacity'=>2,'price'=>160,'description'=>'A bright room with twin beds, suitable for friends or colleagues travelling together.','status'=>'Available'],
            ['number'=>'302','type'=>'Family Deluxe','capacity'=>5,'price'=>390,'description'=>'A larger family room with flexible sleeping arrangements and generous space.','status'=>'Cleaning'],
        ] as $room) Room::firstOrCreate(['number' => $room['number']], $room);
    }
}
