<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    use \Sushi\Sushi;

    public function getRows()
    {
        return [
            ['id' => 1, 'sub' => 'fb', 'name' => 'Facebook', 'prefix' => 'https://www.facebook.com/'],
            ['id' => 2, 'sub' => 'x', 'name' => 'X', 'prefix' => 'https://x.com/'],
            ['id' => 3, 'sub' => 'ig', 'name' => 'Instagram', 'prefix' => 'https://www.instagram.com/'],
            ['id' => 4, 'sub' => 'yt', 'name' => 'YouTube', 'prefix' => 'https://www.youtube.com/@'],
            ['id' => 5, 'sub' => 'li', 'name' => 'LinkedIn', 'prefix' => 'https://www.linkedin.com/'],
            ['id' => 6, 'sub' => 'pi', 'name' => 'Pinterest', 'prefix' => 'https://www.pinterest.com/'],
            ['id' => 7, 'sub' => 'wa', 'name' => 'WhatsApp', 'prefix' => 'https://wa.me/'],
            ['id' => 8, 'sub' => 'tg', 'name' => 'Telegram', 'prefix' => 'https://t.me/'],
            ['id' => 9, 'sub' => 'sc', 'name' => 'Snapchat', 'prefix' => 'https://www.snapchat.com/'],
            ['id' => 10, 'sub' => 'tt', 'name' => 'TikTok', 'prefix' => 'https://www.tiktok.com/@'],
            ['id' => 11, 'sub' => 're', 'name' => 'Reddit', 'prefix' => 'https://www.reddit.com/'],
            ['id' => 12, 'sub' => 'wa', 'name' => 'Whatsapp', 'prefix' => 'https://wa.me/'],
        ];
    }
}
