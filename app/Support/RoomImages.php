<?php

namespace App\Support;

class RoomImages
{
    public static function for(string $type): string
    {
        $t=strtolower($type);
        $key=str_contains($t,'family')?'1566665797739-1674de7a421a':(str_contains($t,'suite')?'1616486338812-3dadae4b4ace':(str_contains($t,'deluxe')?'1590490360182-c33d57733427':'1611892440504-42a792e24d32'));
        return 'https://images.unsplash.com/photo-'.$key.'?auto=format&fit=crop&w=900&q=80';
    }
}
