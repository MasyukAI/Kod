<?php

namespace App\Services;

class Parser
{
    public static function urlToHost($value): string
    {
        return match (parse_url('https://'.$value)['host']) {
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
            'www.android.com', 'android.com' => 'Android',
            'www.github.com', 'github.com' => 'GitHub',
            'www.gitlab.com', 'gitlab.com' => 'GitLab',
            'www.bitbucket.com', 'bitbucket.com' => 'Bitbucket',
            'www.docker.com', 'docker.com' => 'Docker',
            'www.kubernetes.com', 'kubernetes.com' => 'Kubernetes',
            'www.wordpress.com', 'wordpress.com' => 'WordPress',
            'www.shopify.com', 'shopify.com' => 'Shopify',
            'www.wix.com', 'wix.com' => 'Wix',
            'www.squarespace.com', 'squarespace.com' => 'Squarespace',
            'www.blogger.com', 'blogger.com' => 'Blogger',
            'www.tumblr.com', 'tumblr.com' => 'Tumblr',
            'www.medium.com', 'medium.com' => 'Medium',
            'www.substack.com', 'substack.com' => 'Substack',
            'www.patreon.com', 'patreon.com' => 'Patreon',
            'www.onlyfans.com', 'onlyfans.com' => 'OnlyFans',
            'apps.apple.com' => 'Apple App Store',
            'play.google.com' => 'Google Play Store',
            default => parse_url('https://'.$value)['host']
        };
    }
}
