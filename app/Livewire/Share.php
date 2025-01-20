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
    
    // Custom share text
    public $customShareText = '';
    
    // Social platforms configuration
    protected $socialPlatforms = [
        'facebook' => [
            'name' => 'Facebook',
            'color' => 'primary',
            'icon' => 'facebook',
        ],
        'twitter' => [
            'name' => 'Twitter (X)',
            'color' => 'success',
            'icon' => 'twitter',
        ],
        'linkedin' => [
            'name' => 'LinkedIn',
            'color' => 'secondary',
            'icon' => 'linkedin',
        ],
        'whatsapp' => [
            'name' => 'WhatsApp',
            'color' => 'warning',
            'icon' => 'whatsapp',
        ],
        'telegram' => [
            'name' => 'Telegram',
            'color' => 'info',
            'icon' => 'telegram',
        ],
        'reddit' => [
            'name' => 'Reddit',
            'color' => 'danger',
            'icon' => 'reddit',
        ],
        'email' => [
            'name' => 'Email',
            'color' => 'gray',
            'icon' => 'mail',
        ],
    ];

    public function mount()
    {
        $this->customShareText = "Check out my Kod: {$this->record->name}";
    }

    // Generate QR codes
    public function getKodQrCode()
    {
        return QrCode::size(200)
            ->format('svg')
            ->style('round')
            ->eye('circle')
            ->margin(1)
            ->generate("https://kod.to/{$this->record->kod}");
    }

    public function getHubQrCode()
    {
        return QrCode::size(200)
            ->format('svg')
            ->style('round')
            ->eye('circle')
            ->margin(1)
            ->generate("https://kod.to/@{$this->record->kod}");
    }

    // Track share clicks
    public function trackShareClick($platform)
    {
        $this->shareClicks[$platform] = ($this->shareClicks[$platform] ?? 0) + 1;
        
        // Log the share event
        activity()
            ->performedOn($this->record)
            ->log("Shared on {$platform}");
    }

    // Get sharing URLs
    public function getSharingUrl($platform)
    {
        $url = urlencode("https://kod.to/{$this->record->kod}");
        $text = urlencode($this->customShareText);

        return match($platform) {
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
            'twitter' => "https://twitter.com/intent/tweet?text={$text}&url={$url}",
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
            'whatsapp' => "https://api.whatsapp.com/send?text={$text}%20{$url}",
            'telegram' => "https://t.me/share/url?url={$url}&text={$text}",
            'reddit' => "https://reddit.com/submit?url={$url}&title={$text}",
            'email' => "mailto:?subject={$text}&body={$url}",
            default => '',
        };
    }

    public function getSocialPlatforms()
    {
        return $this->socialPlatforms;
    }

    // Generate preview text for different formats
    public function getPreviewText($format)
    {
        $url = "https://kod.to/{$this->record->kod}";
        $name = $this->record->name;

        return match($format) {
            'html' => "<a href=\"{$url}\" target=\"_blank\">Visit {$name}</a>",
            'markdown' => "[Visit {$name}]({$url})",
            'bbcode' => "[url={$url}]Visit {$name}[/url]",
            'plain' => "Visit {$name}: {$url}",
            default => '',
        };
    }

    public function render()
    {
        return view('livewire.share', [
            'socialPlatforms' => $this->getSocialPlatforms(),
            'kodQr' => $this->getKodQrCode(),
            'hubQr' => $this->getHubQrCode(),
        ]);
    }
}
