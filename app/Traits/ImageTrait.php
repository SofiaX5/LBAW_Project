<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


trait ImageTrait
{
    public static function createImage(Request $request, string $type, int $id) {
        if ($type == 'profile_image') {
            $url = $request->file('profile_image')->store('profile_images', 'public');
            DB::table('image')->insert([
                'user_id' => $id,
                'url' => $url,
            ]);
        } else if ($type == 'event_image') {
            $urls = [];
            foreach ($request->event_image as $image) {
                $url = $image->store('event_images', 'public');
                DB::table('image')->insert([
                    'event_id' => $id,
                    'url' => $url,
                ]);
                array_push($urls, $url);
            }
            return $urls;
        } else if ($type == 'comment_image') {
            $url = $request->file('comment_image')->store('comment_images', 'public');
            DB::table('image')->insert([
                'comment_id' => $id,
                'url' => $url,
            ]);
        }
        return $url;
    }

    public static function destroyImage(string $url){
        DB::table('image')->where('url', '=', $url)->delete();
        Storage::disk('public')->delete($url);
    }
    
    public static function UpdateImage(Request $request, string $type, string $old_url, int $id) {
        self::destroyImage($old_url);
        $url = self::createImage($request, $type, $id);
        return $url;
    }

    public static function AddEventImage(Request $request, int $id) {
        $url = self::createImage($request, 'event_image', $id);
        return $url;
    }
}