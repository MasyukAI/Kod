<?php

declare(strict_types=1);

namespace App\Services;

final class UrlParser
{
    public static function urlToHost($value): string
    {
        // Parse the URL and get the host
        $host = parse_url((string) $value)['host'] ?? '';

        // Split the host into parts
        $parts = explode('.', $host);

        // Check for specific handling of WordPress and Blogspot
        if (count($parts) >= 2) {
            $rootDomain = implode('.', array_slice($parts, -2));
            // Only return names for these specific domains
            if ($rootDomain === 'wordpress.com') {
                return 'WordPress';
            }

            // Only return names for these specific domains
            if ($rootDomain === 'blogspot.com') {
                return 'Blogger';
            }
        }

        // Match against other predefined domains
        return match ($host) {
            'www.google.com', 'google.com' => 'Google',
            'www.bing.com', 'bing.com' => 'Bing',
            'www.yahoo.com', 'yahoo.com' => 'Yahoo',
            'www.duckduckgo.com', 'duckduckgo.com' => 'DuckDuckGo',
            'www.wikipedia.org', 'wikipedia.org' => 'Wikipedia',
            'www.x.com', 'x.com' => 'X',
            'www.youtube.com', 'youtube.com' => 'YouTube',
            'www.facebook.com', 'facebook.com' => 'Facebook',
            'www.instagram.com', 'instagram.com' => 'Instagram',
            'www.twitter.com', 'twitter.com' => 'Twitter',
            'www.tiktok.com', 'tiktok.com' => 'TikTok',
            'www.linkedin.com', 'linkedin.com' => 'LinkedIn',
            'www.whatsapp.com', 'whatsapp.com' => 'WhatsApp',
            'www.telegram.com', 'telegram.com' => 'Telegram',
            'www.discord.com', 'discord.com' => 'Discord',
            'www.zoom.com', 'zoom.com' => 'Zoom',
            'www.meet.google.com', 'meet.google.com' => 'Google Meet',
            'www.meet.jit.si', 'meet.jit.si' => 'Jitsi Meet',
            'www.skype.com', 'skype.com' => 'Skype',
            'www.microsoft.com', 'microsoft.com' => 'Microsoft',
            'www.apple.com', 'apple.com' => 'Apple',
            'apps.apple.com' => 'Apple App Store',
            'play.google.com' => 'Google Play Store',
            'www.android.com', 'android.com' => 'Android',
            'www.github.com', 'github.com' => 'GitHub',
            'www.gitlab.com', 'gitlab.com' => 'GitLab',
            'www.bitbucket.com', 'bitbucket.com' => 'Bitbucket',
            'www.docker.com', 'docker.com' => 'Docker',
            'www.kubernetes.com', 'kubernetes.com' => 'Kubernetes',
            'www.shopify.com', 'shopify.com' => 'Shopify',
            'www.wix.com', 'wix.com' => 'Wix',
            'www.squarespace.com', 'squarespace.com' => 'Squarespace',
            'www.threads.net', 'threads.net' => 'Threads',
            'www.viber.com', 'viber.com' => 'Viber',
            'www.kakaocorp.com', 'kakaocorp.com' => 'KakaoTalk',
            'www.weixin.qq.com', 'weixin.qq.com' => 'WeChat Work',
            'www.kuaishou.com', 'kuaishou.com' => 'Kuaishou',
            'www.zalo.me', 'zalo.me' => 'Zalo',
            'www.bigo.tv', 'bigo.tv' => 'Bigo Live',
            'www.likee.video', 'likee.video' => 'Likee',
            'www.picsart.com', 'picsart.com' => 'Picsart',
            'www.qzone.qq.com', 'qzone.qq.com' => 'Qzone',
            'www.crowdfireapp.com', 'crowdfireapp.com' => 'Crowdfire',
            'www.ko-fi.com', 'ko-fi.com' => 'Ko-fi',
            'www.buymeacoffee.com', 'buymeacoffee.com' => 'Buy Me a Coffee',
            'www.gofundme.com', 'gofundme.com' => 'GoFundMe',
            'www.kickstarter.com', 'kickstarter.com' => 'Kickstarter',
            'www.indiegogo.com', 'indiegogo.com' => 'Indiegogo',
            'www.shopee.com', 'shopee.com' => 'Shopee',
            'www.lazada.com', 'lazada.com' => 'Lazada',
            default => $host // Return the host for unknown domains
        };
    }
}
