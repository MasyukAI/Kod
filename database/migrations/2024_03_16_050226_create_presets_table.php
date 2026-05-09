<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('presets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('action_type_id');
            $table->string('name');
            $table->string('sub');
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->string('domain')->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedSmallInteger('sort')->nullable();
            $table->timestampsTz();
        });

        $platforms = [
            ['action_type_id' => 7, 'name' => 'Email', 'sub' => 'email'],
            ['action_type_id' => 6, 'name' => 'Call', 'sub' => 'call'],
            ['action_type_id' => 4, 'name' => 'FaceTime', 'sub' => 'facetime'],
            ['action_type_id' => 8, 'name' => 'iMessage', 'sub' => 'imessage'],
            ['action_type_id' => 9, 'name' => 'SMS', 'sub' => 'sms'],
            ['action_type_id' => 2, 'name' => 'Location', 'sub' => 'location', 'prefix' => 'maps.app.goo.gl/'],
            ['action_type_id' => 2, 'name' => 'Google Maps', 'sub' => 'googlemaps', 'domain' => 'maps.app.goo.gl,www.google.com/maps'],
            ['action_type_id' => 2, 'name' => 'Waze', 'sub' => 'waze', 'prefix' => 'www.waze.com/en/live-map/directions/'],
            ['action_type_id' => 2, 'name' => 'Wikipedia', 'sub' => 'wikipedia', 'domain' => 'wikipedia.org'],
            ['action_type_id' => 2, 'name' => 'Zoom', 'sub' => 'zoom', 'domain' => 'zoom.us'],
            ['action_type_id' => 2, 'name' => 'Google Meet', 'sub' => 'googlemeet', 'prefix' => 'meet.google.com/'],
            ['action_type_id' => 6, 'name' => 'Toll Free', 'sub' => 'tollfree'],
            ['action_type_id' => 2, 'name' => 'Facebook', 'sub' => 'facebook', 'prefix' => 'www.facebook.com/'],
            ['action_type_id' => 2, 'name' => 'Instagram', 'sub' => 'instagram', 'prefix' => 'www.instagram.com/'],
            ['action_type_id' => 2, 'name' => 'TikTok', 'sub' => 'tiktok', 'prefix' => 'www.tiktok.com/@'],
            ['action_type_id' => 2, 'name' => 'YouTube', 'sub' => 'youtube', 'prefix' => 'www.youtube.com/@'],
            ['action_type_id' => 5, 'name' => 'WhatsApp', 'sub' => 'whatsapp', 'prefix' => 'wa.me/'],
            ['action_type_id' => 2, 'name' => 'X', 'sub' => 'x', 'prefix' => 'x.com/'],
            ['action_type_id' => 2, 'name' => 'LinkedIn', 'sub' => 'linkedin', 'prefix' => 'www.linkedin.com/in/'],
            ['action_type_id' => 2, 'name' => 'Lemon8', 'sub' => 'lemon8', 'prefix' => 'www.lemon8-app.com/@'],
            ['action_type_id' => 2, 'name' => 'Threads', 'sub' => 'threads', 'prefix' => 'www.threads.net/@'],
            ['action_type_id' => 2, 'name' => 'Tinder', 'sub' => 'tinder', 'prefix' => 'tinder.com/@'],
            ['action_type_id' => 2, 'name' => 'Snapchat', 'sub' => 'snapchat', 'prefix' => 'www.snapchat.com/add/'],
            ['action_type_id' => 2, 'name' => 'Reddit', 'sub' => 'reddit', 'prefix' => 'www.reddit.com/user/'],
            ['action_type_id' => 2, 'name' => 'Pinterest', 'sub' => 'pinterest', 'prefix' => 'www.pinterest.com/'],
            ['action_type_id' => 2, 'name' => 'Discord', 'sub' => 'discord', 'prefix' => 'discord.gg/'],
            ['action_type_id' => 2, 'name' => 'Twitch', 'sub' => 'twitch', 'prefix' => 'www.twitch.tv/'],
            ['action_type_id' => 2, 'name' => 'Telegram', 'sub' => 'telegram', 'prefix' => 't.me/'],
            ['action_type_id' => 2, 'name' => 'LINE', 'sub' => 'line', 'prefix' => 'line.me/R/ti/p/'],
            ['action_type_id' => 2, 'name' => 'Quora', 'sub' => 'quora', 'prefix' => 'www.quora.com/profile/'],
            ['action_type_id' => 2, 'name' => 'Clubhouse', 'sub' => 'clubhouse', 'prefix' => 'www.clubhouse.com/'],
            ['action_type_id' => 2, 'name' => 'Spotify', 'sub' => 'spotify', 'prefix' => 'open.spotify.com/artist/'],
            ['action_type_id' => 2, 'name' => 'Apple Music', 'sub' => 'applemusic', 'prefix' => 'music.apple.com/us/artist/'],
            ['action_type_id' => 2, 'name' => 'SoundCloud', 'sub' => 'soundcloud', 'prefix' => 'soundcloud.com/'],
            ['action_type_id' => 2, 'name' => 'Amazon Music', 'sub' => 'amazonmusic', 'prefix' => 'music.amazon.com/artists/'],
            ['action_type_id' => 2, 'name' => 'Vimeo', 'sub' => 'vimeo', 'prefix' => 'vimeo.com/'],
            ['action_type_id' => 2, 'name' => 'Flickr', 'sub' => 'flickr', 'prefix' => 'www.flickr.com/'],
            ['action_type_id' => 2, 'name' => 'Tumblr', 'sub' => 'tumblr', 'prefix' => 'www.tumblr.com/'],
            ['action_type_id' => 2, 'name' => 'Medium', 'sub' => 'medium', 'suffix' => '.medium.com'],
            ['action_type_id' => 2, 'name' => 'Deezer', 'sub' => 'deezer', 'prefix' => 'www.deezer.com/us/artist/'],
            ['action_type_id' => 2, 'name' => 'Dailymotion', 'sub' => 'dailymotion', 'prefix' => 'www.dailymotion.com/'],
            ['action_type_id' => 2, 'name' => 'Tidal', 'sub' => 'tidal', 'prefix' => 'tidal.com/browse/artist/'],
            ['action_type_id' => 2, 'name' => 'Behance', 'sub' => 'behance', 'prefix' => 'www.behance.net/'],
            ['action_type_id' => 2, 'name' => 'Github', 'sub' => 'github', 'prefix' => 'github.com/'],
            ['action_type_id' => 2, 'name' => 'GitLab', 'sub' => 'gitlab', 'prefix' => 'gitlab.com/'],
            ['action_type_id' => 2, 'name' => 'Blogger', 'sub' => 'blogger', 'suffix' => '.blogspot.com'],
            ['action_type_id' => 2, 'name' => 'WordPress', 'sub' => 'wordpress', 'suffix' => '.wordpress.com'],
            ['action_type_id' => 2, 'name' => 'DeviantArt', 'sub' => 'deviantart', 'prefix' => 'www.deviantart.com/'],
            ['action_type_id' => 2, 'name' => 'Patreon', 'sub' => 'patreon', 'prefix' => 'www.patreon.com/'],
            ['action_type_id' => 2, 'name' => 'Buy Me a Coffee', 'sub' => 'buymeacoffee', 'prefix' => 'buymeacoffee.com/'],
            ['action_type_id' => 2, 'name' => 'Ko-fi', 'sub' => 'ko-fi', 'prefix' => 'ko-fi.com/'],
            ['action_type_id' => 2, 'name' => 'Boosty', 'sub' => 'boosty', 'prefix' => 'www.boosty.to/'],
            ['action_type_id' => 2, 'name' => 'Weibo', 'sub' => 'weibo', 'prefix' => 'weibo.com/u/'], // all number
            ['action_type_id' => 2, 'name' => 'Kuaishou', 'sub' => 'kuaishou', 'prefix' => 'www.kuaishou.com/profile/'],
            ['action_type_id' => 2, 'name' => 'Douyin', 'sub' => 'douyin', 'prefix' => 'www.douyin.com/user/'],
            ['action_type_id' => 2, 'name' => 'Xiaohongshu', 'sub' => 'xiaohongshu', 'prefix' => 'www.xiaohongshu.com/user/profile/'],
            ['action_type_id' => 2, 'name' => 'Bigo Live', 'sub' => 'bigolive', 'prefix' => 'www.bigo.tv/user/'], // all number
            ['action_type_id' => 2, 'name' => 'Picsart', 'sub' => 'picsart', 'prefix' => 'picsart.com/u/'],
            ['action_type_id' => 2, 'name' => 'Pinkary', 'sub' => 'pinkary', 'prefix' => 'pinkary.com/@'],
            ['action_type_id' => 2, 'name' => 'VK', 'sub' => 'vk', 'prefix' => 'vk.com/'], // all number
            ['action_type_id' => 2, 'name' => 'Mastodon', 'sub' => 'mastodon', 'prefix' => 'mastodon.social/@'],
            ['action_type_id' => 2, 'name' => 'Mix', 'sub' => 'mix', 'prefix' => 'mix.com/'],
            ['action_type_id' => 2, 'name' => 'Bluesky', 'sub' => 'bsky', 'prefix' => 'bsky.app/profile/'],
            ['action_type_id' => 2, 'name' => 'Odnoklassniki', 'sub' => 'ok.ru', 'prefix' => 'ok.ru/profile/'],
            ['action_type_id' => 2, 'name' => 'Codeforces', 'sub' => 'codeforces', 'prefix' => 'codeforces.com/profile/'],
            ['action_type_id' => 2, 'name' => 'Pandora', 'sub' => 'pandora', 'prefix' => 'www.pandora.com/profile/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Viber', 'sub' => 'viber', 'prefix' => 'www.viber.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'KakaoTalk', 'sub' => 'kakaotalk', 'prefix' => 'www.kakao.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'WeChat', 'sub' => 'wechat', 'prefix' => 'www.wechat.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'WeChat Work', 'sub' => 'wechatwork', 'prefix' => 'work.weixin.qq.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Renren', 'sub' => 'renren', 'prefix' => 'www.renren.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Zalo', 'sub' => 'zalo', 'prefix' => 'zalo.me/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Likee', 'sub' => 'likee', 'prefix' => 'likee.video/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Vevo', 'sub' => 'vevo', 'prefix' => 'www.vevo.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Uplive', 'sub' => 'uplive', 'prefix' => 'up.live/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Qzone', 'sub' => 'qzone', 'prefix' => 'qzone.qq.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Onlyfans', 'sub' => 'onlyfans', 'prefix' => 'onlyfans.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'GoFundMe', 'sub' => 'gofundme', 'prefix' => 'www.gofundme.com/', 'is_active' => 0],  // Got 2 f/ charity/
            ['action_type_id' => 2, 'name' => 'Kickstarter', 'sub' => 'kickstarter', 'prefix' => 'www.kickstarter.com/profile/', 'is_active' => 0],  // Got /projects
            ['action_type_id' => 2, 'name' => 'Indiegogo', 'sub' => 'indiegogo', 'prefix' => 'www.indiegogo.com/projects/', 'is_active' => 0], // got individuals
            ['action_type_id' => 2, 'name' => 'Skype', 'sub' => 'skype', 'prefix' => 'www.skype.com/', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Address', 'sub' => 'address', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Phone', 'sub' => 'phone', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Goo', 'sub' => 'goo', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Chat', 'sub' => 'chat', 'is_active' => 0],
            ['action_type_id' => 2, 'name' => 'Truth Social', 'sub' => 'truthsocial', 'prefix' => 'truthsocial.com/@'],
            ['action_type_id' => 2, 'name' => 'Substack', 'sub' => 'substack', 'prefix' => 'substack.com/@'],
            ['action_type_id' => 2, 'name' => 'Calendly', 'sub' => 'calendly', 'prefix' => 'calendly.com/'],
            ['action_type_id' => 2, 'name' => 'Web', 'sub' => 'web', 'is_active' => 0],
        ];

        $counter = 1;

        foreach ($platforms as $platform) {
            $platform['sort'] = $counter++;
            DB::table('presets')->insert([
                'action_type_id' => $platform['action_type_id'],
                'name' => $platform['name'],
                'sub' => $platform['sub'],
                'prefix' => $platform['prefix'] ?? null,
                'suffix' => $platform['suffix'] ?? null,
                'domain' => $platform['domain'] ?? null,
                'is_active' => $platform['is_active'] ?? 1,
                'sort' => $platform['sort'],
            ]);
        }
    }
};
