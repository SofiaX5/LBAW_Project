<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


trait ImageTrait
{
    public static function createImage(Request $request, string $type){
        if ($type == 'profile_image') {
            $url = $request->file('profile_image')->store('profile_images', 'public');
        } else if ($type == 'event_image') {
            $url = $request->file('event_image')->store('event_images', 'public');
        } else if ($type == 'comment_image') {
            $url = $request->file('comment_image')->store('comment_images', 'public');
        }
        return $url;
    }

    public static function destroyImage(string $url){
        Storage::disk('public')->delete($url);
    }
    
    public static function UpdateImage(Request $request, string $type, string $old_url) {
        self::destroyImage($old_url);
        $url = self::createImage($request, $type);
        return $url;
    }
}