<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Contracts\RendersQrCode;
use App\Models\Kod;
use App\Models\Qr;
use Illuminate\Support\HtmlString;
use Illuminate\View\View;
use Livewire\Component;

final class Share extends Component
{
    private const array DEFAULT_QR_DATA = [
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
        'merge_percentage' => null,
    ];

    public Kod $record;

    // Track share clicks
    public $shareClicks = [];

    // Custom share text (bound to the textarea in your view)
    public $customShareText = '';

    protected RendersQrCode $qrCodeRenderer;

    // Social platforms configuration with additional platforms
    protected $socialPlatforms = [
        'facebook' => [
            'name' => 'Facebook',
            'color' => 'info',
            'icon' => 'facebook',
        ],
        'twitter' => [
            'name' => 'X',
            'color' => 'secondary',
            'icon' => 'twitter',
        ],
        'linkedin' => [
            'name' => 'LinkedIn',
            'color' => 'primary',
            'icon' => 'linkedin',
        ],
        'whatsapp' => [
            'name' => 'WhatsApp',
            'color' => 'success',
            'icon' => 'whatsapp',
        ],
        'telegram' => [
            'name' => 'Telegram',
            'color' => 'primary',
            'icon' => 'telegram',
        ],
        'reddit' => [
            'name' => 'Reddit',
            'color' => 'danger',
            'icon' => 'reddit',
        ],
        'email' => [
            'name' => 'Email',
            'color' => 'secondary',
            'icon' => 'email',
        ],
        // Additional platforms:
        'pinterest' => [
            'name' => 'Pinterest',
            'color' => 'red',
            'icon' => 'pinterest',
        ],
        'tumblr' => [
            'name' => 'Tumblr',
            'color' => 'navy',
            'icon' => 'tumblr',
        ],
        'threads' => [
            'name' => 'Threads',
            'color' => 'dark', // Adjust to your preferred Threads color
            'icon' => 'threads',
        ],
    ] {
        get {
            return $this->socialPlatforms;
        }
    }

    public function mount(): void
    {
        // Initialize the custom share text.
        $this->customShareText = "Check out my Kod: {$this->record->name}";
    }

    public function boot(RendersQrCode $qrCodeRenderer): void
    {
        $this->qrCodeRenderer = $qrCodeRenderer;
    }

    // Generate QR code for the Kod URL using QrKod component
    public function getKodQrCode(): HtmlString|string
    {
        return $this->renderQrCode(false, "https://kod.to/{$this->record->kod}");
    }

    // Generate QR code for the Hub URL using QrKod component
    public function getHubQrCode(): HtmlString|string
    {
        return $this->renderQrCode(true, "https://kod.to/@{$this->record->kod}");
    }

    // Build sharing URLs dynamically using the custom share text.
    public function getSharingUrl($platform): string
    {
        $url = "https://kod.to/{$this->record->fullKod}";
        // Combine your custom share text and the URL, separated by a newline or space as you prefer.
        $shareMessage = "$this->customShareText\n$url";
        // URL-encode the share message.
        $encodedText = urlencode($shareMessage);

        return match ($platform) {
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($url),
            'twitter' => 'https://twitter.com/intent/tweet?text='.urlencode((string) $this->customShareText).'&url='.urlencode($url),
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url='.urlencode($url),
            'whatsapp' => 'https://api.whatsapp.com/send?text='.urlencode($shareMessage),
            'telegram' => 'https://t.me/share/url?url='.urlencode($url).'&text='.urlencode((string) $this->customShareText),
            'reddit' => 'https://reddit.com/submit?url='.urlencode($url).'&title='.urlencode((string) $this->customShareText),
            'email' => 'mailto:?subject='.urlencode((string) $this->customShareText).'&body='.urlencode($url),
            'pinterest' => 'https://www.pinterest.com/pin/create/button/?url='.urlencode($url).'&description='.urlencode((string) $this->customShareText),
            'tumblr' => 'https://www.tumblr.com/widgets/share/tool?canonicalUrl='.urlencode($url).'&caption='.urlencode((string) $this->customShareText),
            'threads' => 'https://www.threads.net/intent/post?text='.$encodedText,
            default => '',
        };
    }

    // Generate preview text in various formats.
    public function getPreviewText($format): string
    {
        $url = "https://kod.to/{$this->record->kod}";
        $name = $this->record->name;

        return match ($format) {
            'html' => "<a href=\"$url\" target=\"_blank\">Visit $name</a>",
            'markdown' => "[Visit $name]($url)",
            'bbcode' => "[url=$url]Visit {$name}[/url]",
            'plain' => "Visit $name: $url",
            default => '',
        };
    }

    public function render(): View
    {
        return view('livewire.share', [
            'socialPlatforms' => $this->socialPlatforms,
            'kodQr' => $this->getKodQrCode(),
            'hubQr' => $this->getHubQrCode(),
        ]);
    }

    private function renderQrCode(bool $isHub, string $link): HtmlString|string
    {
        return $this->qrCodeRenderer->render(
            record: $this->record,
            data: $this->getQrData($isHub),
            isHub: $isHub,
            link: $link,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function getQrData(bool $isHub): array
    {
        return Qr::query()
            ->where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', $isHub)
            ->first()?->toArray() ?? self::DEFAULT_QR_DATA;
    }
}
