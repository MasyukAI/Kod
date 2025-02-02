<?php

namespace App\Livewire;

use App\Models\Kod;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

    // Generate QR code for the Kod URL
    public function getKodQrCode()
    {
        return QrCode::size(200)
            ->format('svg')
            ->style('round')
            ->eye('circle')
            ->margin(1)
            ->generate("https://kod.to/{$this->record->kod}");
    }

    // Generate QR code for the Hub URL
    public function getHubQrCode()
    {
        return QrCode::size(200)
            ->format('svg')
            ->style('round')
            ->eye('circle')
            ->margin(1)
            ->generate("https://kod.to/@{$this->record->kod}");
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
        $url  = urlencode("https://kod.to/{$this->record->kod}");
        $text = urlencode($this->customShareText);

        return match($platform) {
            'facebook'  => "https://www.facebook.com/sharer/sharer.php?u={$url}",
            'twitter'   => "https://twitter.com/intent/tweet?text={$text}&url={$url}",
            'linkedin'  => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
            'whatsapp'  => "https://api.whatsapp.com/send?text={$text}%20{$url}",
            'telegram'  => "https://t.me/share/url?url={$url}&text={$text}",
            'reddit'    => "https://reddit.com/submit?url={$url}&title={$text}",
            'email'     => "mailto:?subject={$text}&body={$url}",
            'pinterest' => "https://www.pinterest.com/pin/create/button/?url={$url}&description={$text}",
            'tumblr'    => "https://www.tumblr.com/widgets/share/tool?canonicalUrl={$url}&caption={$text}",
            'threads' => "https://www.threads.net/share?url={$url}&text={$text}",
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
