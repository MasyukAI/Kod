<?php

namespace App\Livewire;

use App\Models\Kod;
use App\Models\Qr;
use Livewire\Component;

class Share extends Component
{
    public Kod $record;

    // Track share clicks
    public $shareClicks = [];

    // Custom share text (bound to the textarea in your view)
    public $customShareText = '';

    // Social platforms configuration with additional platforms
    protected $socialPlatforms = [
        'facebook' => [
            'name'  => 'Facebook',
            'color' => 'info',
            'icon'  => 'facebook',
        ],
        'twitter' => [
            'name'  => 'X',
            'color' => 'secondary',
            'icon'  => 'twitter',
        ],
        'linkedin' => [
            'name'  => 'LinkedIn',
            'color' => 'primary',
            'icon'  => 'linkedin',
        ],
        'whatsapp' => [
            'name'  => 'WhatsApp',
            'color' => 'success',
            'icon'  => 'whatsapp',
        ],
        'telegram' => [
            'name'  => 'Telegram',
            'color' => 'primary',
            'icon'  => 'telegram',
        ],
        'reddit' => [
            'name'  => 'Reddit',
            'color' => 'danger',
            'icon'  => 'reddit',
        ],
        'email' => [
            'name'  => 'Email',
            'color' => 'secondary',
            'icon'  => 'email',
        ],
        // Additional platforms:
        'pinterest' => [
            'name'  => 'Pinterest',
            'color' => 'red',
            'icon'  => 'pinterest',
        ],
        'tumblr' => [
            'name'  => 'Tumblr',
            'color' => 'navy',
            'icon'  => 'tumblr',
        ],
        'threads' => [
            'name'  => 'Threads',
            'color' => 'dark', // Adjust to your preferred Threads color
            'icon'  => 'threads',
        ],
    ];

    public function mount()
    {
        // Initialize the custom share text.
        $this->customShareText = "Check out my Kod: {$this->record->name}";
    }

    // Generate QR code for the Kod URL using QrKod component
    public function getKodQrCode()
    {
        $qrComponent = new \App\Livewire\App\QrKod();
        $qrComponent->record = $this->record;
        $qrComponent->is_hub = false;
        $qrComponent->link = "https://kod.to/{$this->record->kod}";

        // Get saved QR settings
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', false)
            ->first();

        $qrComponent->data = $data ? $data->toArray() : [
            'style' => 'round',
            'eye' => 'circle',
            'margin' => 1,
            'style_size' => '0.5',
            'color' => null,
            'background_color' => null,
            'gradient_from' => null,
            'gradient_to' => null,
            'gradient_type' => null,
            'is_gradient' => false,
            'is_eye_color' => false,
            'eye_color_inner_0' => null,
            'eye_color_outer_0' => null,
            'eye_color_inner_1' => null,
            'eye_color_outer_1' => null,
            'eye_color_inner_2' => null,
            'eye_color_outer_2' => null,
            'merge' => null,
            'merge_percentage' => null
        ];

        return $qrComponent->qr();
    }

    // Generate QR code for the Hub URL using QrKod component
    public function getHubQrCode()
    {
        $qrComponent = new \App\Livewire\App\QrKod();
        $qrComponent->record = $this->record;
        $qrComponent->is_hub = true;
        $qrComponent->link = "https://kod.to/@{$this->record->kod}";

        // Get saved QR settings
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', true)
            ->first();

        $qrComponent->data = $data ? $data->toArray() : [
            'style' => 'round',
            'eye' => 'circle',
            'margin' => 1,
            'style_size' => '0.5',
            'color' => null,
            'background_color' => null,
            'gradient_from' => null,
            'gradient_to' => null,
            'gradient_type' => null,
            'is_gradient' => false,
            'is_eye_color' => false,
            'eye_color_inner_0' => null,
            'eye_color_outer_0' => null,
            'eye_color_inner_1' => null,
            'eye_color_outer_1' => null,
            'eye_color_inner_2' => null,
            'eye_color_outer_2' => null,
            'merge' => null,
            'merge_percentage' => null
        ];

        return $qrComponent->qr();
    }

    // Track share clicks and log the event
    public function trackShareClick($platform)
    {
        $this->shareClicks[$platform] = ($this->shareClicks[$platform] ?? 0) + 1;

        activity()
            ->performedOn($this->record)
            ->log("Shared on {$platform}");
    }

    // Build sharing URLs dynamically using the custom share text.
    public function getSharingUrl($platform)
    {
        $url  = "https://kod.to/{$this->record->kod}";
        // Combine your custom share text and the URL, separated by a newline or space as you prefer.
        $shareMessage = "{$this->customShareText}\n{$url}";
        // URL-encode the share message.
        $encodedText = urlencode($shareMessage);

        return match($platform) {
            'facebook'  => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($url),
            'twitter'   => "https://twitter.com/intent/tweet?text=" . urlencode($this->customShareText) . "&url=" . urlencode($url),
            'linkedin'  => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($url),
            'whatsapp'  => "https://api.whatsapp.com/send?text=" . urlencode($shareMessage),
            'telegram'  => "https://t.me/share/url?url=" . urlencode($url) . "&text=" . urlencode($this->customShareText),
            'reddit'    => "https://reddit.com/submit?url=" . urlencode($url) . "&title=" . urlencode($this->customShareText),
            'email'     => "mailto:?subject=" . urlencode($this->customShareText) . "&body=" . urlencode($url),
            'pinterest' => "https://www.pinterest.com/pin/create/button/?url=" . urlencode($url) . "&description=" . urlencode($this->customShareText),
            'tumblr'    => "https://www.tumblr.com/widgets/share/tool?canonicalUrl=" . urlencode($url) . "&caption=" . urlencode($this->customShareText),
            'threads'   => "https://www.threads.net/intent/post?text=" . $encodedText,
            default     => '',
        };
    }

    public function getSocialPlatforms()
    {
        return $this->socialPlatforms;
    }

    // Generate preview text in various formats.
    public function getPreviewText($format)
    {
        $url  = "https://kod.to/{$this->record->kod}";
        $name = $this->record->name;

        return match($format) {
            'html'     => "<a href=\"{$url}\" target=\"_blank\">Visit {$name}</a>",
            'markdown' => "[Visit {$name}]({$url})",
            'bbcode'   => "[url={$url}]Visit {$name}[/url]",
            'plain'    => "Visit {$name}: {$url}",
            default    => '',
        };
    }

    public function render()
    {
        return view('livewire.share', [
            'socialPlatforms' => $this->getSocialPlatforms(),
            'kodQr'           => $this->getKodQrCode(),
            'hubQr'           => $this->getHubQrCode(),
        ]);
    }
}
