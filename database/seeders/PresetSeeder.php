<?php

declare(strict_types=1);

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

final class PresetSeeder extends Seeder
{
    public function run()
    {
        $platforms = [
            ['action_type_id' => 7, 'name' => 'Email', 'sub' => 'email', 'prefix' => null, 'suffix' => null],
            ['action_type_id' => 6, 'name' => 'Call', 'sub' => 'call', 'prefix' => null, 'suffix' => null],
            ['action_type_id' => 4, 'name' => 'FaceTime', 'sub' => 'facetime', 'prefix' => null, 'suffix' => null],
            ['action_type_id' => 8, 'name' => 'iMessage', 'sub' => 'imessage', 'prefix' => null, 'suffix' => null],
            ['action_type_id' => 9, 'name' => 'SMS', 'sub' => 'sms', 'prefix' => null, 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Location', 'sub' => 'location', 'prefix' => 'maps.app.goo.gl/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Google Maps', 'sub' => 'googlemaps', 'domain' => 'maps.app.goo.gl,www.google.com/maps'],
            ['action_type_id' => 2, 'name' => 'Waze', 'sub' => 'waze', 'prefix' => 'www.waze.com/en/live-map/directions/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Wikipedia', 'sub' => 'wikipedia', 'domain' => 'wikipedia.org'],
            ['action_type_id' => 2, 'name' => 'Zoom', 'sub' => 'zoom', 'domain' => 'zoom.us'],
            ['action_type_id' => 2, 'name' => 'Google Meet', 'sub' => 'googlemeet', 'prefix' => 'meet.google.com/'],
            ['action_type_id' => 6, 'name' => 'Toll Free', 'sub' => 'tollfree'],
            ['action_type_id' => 2, 'name' => 'Facebook', 'sub' => 'facebook', 'prefix' => 'www.facebook.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Instagram', 'sub' => 'instagram', 'prefix' => 'www.instagram.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'TikTok', 'sub' => 'tiktok', 'prefix' => 'www.tiktok.com/@', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'YouTube', 'sub' => 'youtube', 'prefix' => 'www.youtube.com/@', 'suffix' => null],
            ['action_type_id' => 5, 'name' => 'WhatsApp', 'sub' => 'whatsapp', 'prefix' => 'wa.me/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'X', 'sub' => 'x', 'prefix' => 'x.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'LinkedIn', 'sub' => 'linkedin', 'prefix' => 'www.linkedin.com/in/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Threads', 'sub' => 'threads', 'prefix' => 'www.threads.net/@', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Snapchat', 'sub' => 'snapchat', 'prefix' => 'www.snapchat.com/add/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Reddit', 'sub' => 'reddit', 'prefix' => 'www.reddit.com/user/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Pinterest', 'sub' => 'pinterest', 'prefix' => 'www.pinterest.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Discord', 'sub' => 'discord', 'prefix' => 'discord.gg/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Twitch', 'sub' => 'twitch', 'prefix' => 'www.twitch.tv/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Telegram', 'sub' => 'telegram', 'prefix' => 't.me/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'LINE', 'sub' => 'line', 'prefix' => 'line.me/R/ti/p/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Quora', 'sub' => 'quora', 'prefix' => 'www.quora.com/profile/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Clubhouse', 'sub' => 'clubhouse', 'prefix' => 'www.clubhouse.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Spotify', 'sub' => 'spotify', 'prefix' => 'open.spotify.com/artist/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Apple Music', 'sub' => 'applemusic', 'prefix' => 'music.apple.com/us/artist/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'SoundCloud', 'sub' => 'soundcloud', 'prefix' => 'soundcloud.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Amazon Music', 'sub' => 'amazonmusic', 'prefix' => 'music.amazon.com/artists/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Vimeo', 'sub' => 'vimeo', 'prefix' => 'vimeo.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Flickr', 'sub' => 'flickr', 'prefix' => 'www.flickr.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Tumblr', 'sub' => 'tumblr', 'prefix' => 'www.tumblr.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Medium', 'sub' => 'medium', 'prefix' => null, 'suffix' => '.medium.com'],
            ['action_type_id' => 2, 'name' => 'Deezer', 'sub' => 'deezer', 'prefix' => 'www.deezer.com/us/artist/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Dailymotion', 'sub' => 'dailymotion', 'prefix' => 'www.dailymotion.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Tidal', 'sub' => 'tidal', 'prefix' => 'tidal.com/browse/artist/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Behance', 'sub' => 'behance', 'prefix' => 'www.behance.net/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Github', 'sub' => 'github', 'prefix' => 'github.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'GitLab', 'sub' => 'gitlab', 'prefix' => 'gitlab.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Blogger', 'sub' => 'blogger', 'prefix' => null, 'suffix' => '.blogspot.com'],
            ['action_type_id' => 2, 'name' => 'WordPress', 'sub' => 'wordpress', 'prefix' => null, 'suffix' => '.wordpress.com'],
            ['action_type_id' => 2, 'name' => 'DeviantArt', 'sub' => 'deviantart', 'prefix' => 'www.deviantart.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Patreon', 'sub' => 'patreon', 'prefix' => 'www.patreon.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Buy Me a Coffee', 'sub' => 'buymeacoffee', 'prefix' => 'buymeacoffee.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Ko-fi', 'sub' => 'ko-fi', 'prefix' => 'ko-fi.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Boosty', 'sub' => 'boosty', 'prefix' => 'www.boosty.to/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Weibo', 'sub' => 'weibo', 'prefix' => 'weibo.com/u/', 'suffix' => null], // allnumber
            ['action_type_id' => 2, 'name' => 'Kuaishou', 'sub' => 'kuaishou', 'prefix' => 'www.kuaishou.com/profile/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Douyin', 'sub' => 'douyin', 'prefix' => 'www.douyin.com/user/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Xiaohongshu', 'sub' => 'xiaohongshu', 'prefix' => 'www.xiaohongshu.com/user/profile/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Bigo Live', 'sub' => 'bigolive', 'prefix' => 'www.bigo.tv/user/', 'suffix' => null], // allnumber
            ['action_type_id' => 2, 'name' => 'Picsart', 'sub' => 'picsart', 'prefix' => 'picsart.com/u/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'VK', 'sub' => 'vk', 'prefix' => 'vk.com/', 'suffix' => null], // allnumber
            ['action_type_id' => 2, 'name' => 'Mastodon', 'sub' => 'mastodon', 'prefix' => 'mastodon.social/@', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Mix', 'sub' => 'mix', 'prefix' => 'mix.com/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Odnoklassniki', 'sub' => 'ok.ru', 'prefix' => 'ok.ru/profile/', 'suffix' => null],
            ['action_type_id' => 2, 'name' => 'Codeforces', 'sub' => 'codeforces', 'prefix' => 'codeforces.com/profile/'],
            ['action_type_id' => 2, 'name' => 'Pandora', 'sub' => 'pandora', 'prefix' => 'www.pandora.com/profile/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Viber', 'sub' => 'viber', 'prefix' => 'www.viber.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'KakaoTalk', 'sub' => 'kakaotalk', 'prefix' => 'www.kakao.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'WeChat', 'sub' => 'wechat', 'prefix' => 'www.wechat.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'WeChat Work', 'sub' => 'wechatwork', 'prefix' => 'work.weixin.qq.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Renren', 'sub' => 'renren', 'prefix' => 'www.renren.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Zalo', 'sub' => 'zalo', 'prefix' => 'zalo.me/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Likee', 'sub' => 'likee', 'prefix' => 'likee.video/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Vevo', 'sub' => 'vevo', 'prefix' => 'www.vevo.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Uplive', 'sub' => 'uplive', 'prefix' => 'up.live/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Qzone', 'sub' => 'qzone', 'prefix' => 'qzone.qq.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Onlyfans', 'sub' => 'onlyfans', 'prefix' => 'onlyfans.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'GoFundMe', 'sub' => 'gofundme', 'prefix' => 'www.gofundme.com/', 'suffix' => null, 'is_hidden' => 1],  // Got 2 f/ charity/
            ['action_type_id' => 2, 'name' => 'Kickstarter', 'sub' => 'kickstarter', 'prefix' => 'www.kickstarter.com/profile/', 'suffix' => null, 'is_hidden' => 1],  // Got /projects
            ['action_type_id' => 2, 'name' => 'Indiegogo', 'sub' => 'indiegogo', 'prefix' => 'www.indiegogo.com/projects/', 'suffix' => null, 'is_hidden' => 1], // got individuals
            ['action_type_id' => 2, 'name' => 'Skype', 'sub' => 'skype', 'prefix' => 'www.skype.com/', 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Address', 'sub' => 'address', 'prefix' => null, 'suffix' => null, 'is_hidden' => 1],
            ['action_type_id' => 2, 'name' => 'Phone', 'sub' => 'phone', 'prefix' => null, 'suffix' => null, 'is_hidden' => 1],
        ];

        foreach ($platforms as $platform) {
            DB::table('presets')->insert([
                'action_type_id' => $platform['action_type_id'],
                'name' => $platform['name'],
                'sub' => $platform['sub'],
                'prefix' => $platform['prefix'] ?? null,
                'suffix' => $platform['suffix'] ?? null,
                'domain' => $platform['domain'] ?? null,
                'is_hidden' => $platform['is_hidden'] ?? 0,
            ]);
        }
    }
}
