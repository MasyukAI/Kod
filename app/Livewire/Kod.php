<?php

namespace App\Livewire;

use App\Models\Code;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Kod extends Component
{
    public string $inputCode = '';

    public string $inputType = 'code';

    public bool $status = false;

    public bool $pin = false;

    public $submit = false;

    public ?bool $pinValidity = true;

    public function mount($inputCode = ''): void
    {
        $this->inputCode = $this->sanitize($inputCode);

        if ($this->inputCode !== '') {
            $this->validate();
            // Track the code used directly as links
            $this->handle();
        }
    }

    protected function sanitize(string $inputCode): string
    {
        return str_replace(' ', '', $inputCode);
    }

    protected function handle(): void
    {
        if ($this->code === null) {
            $this->submit = true;
        } elseif ($this->code->status) {
            if (! empty($this->code->pin)) {
                $this->inputType = 'pin';

                return;
            }
            $this->execute();
        } else {
            $this->addError('inputCode', 'The code is not active');
        }
    }

    protected function execute(): void
    {
        match ($this->code->type) {
            'url' => $this->goToUrl(),
            'message' => $this->displayMessage()
        };
    }

    protected function goToUrl(): void
    {
        // Tacking the code used as to redirect

        $this->redirect($this->code->value);
    }

    protected function displayMessage(): void
    {
        // Tracking the code used to display message

        $this->dispatch('open-modal', id: 'message-dialog');

        $this->reset(['inputType', 'inputCode']);
    }

    public function search(): void
    {
        // track the code used as search

        $this->updatedInputCode();

        $this->handle();
    }

    public function updatedInputCode(): void
    {
        $this->resetValidation();
        $this->reset('submit');

        if ($this->inputCode !== '') {
            $this->validate();
        }
    }

    public function handlePin($pin): void
    {
        //$this->pinValidity = false;

        $this->execute();
    }

    #[Computed()]
    public function invalidCode(): bool
    {
        return $this->code === null && $this->inputCode !== '' && $this->submit === true;
    }

    #[Computed]
    public function code(): ?Code
    {
        $code = Code::withoutGlobalScopes()->where('code', $this->inputCode)->first();

        if ($code) {
            $this->status = $code->status == 1;
            $this->pin = ! empty($code->pin);
        }

        return $code;
    }

    #[Computed()]
    public function validCode(): bool
    {
        return $this->code !== null && $this->inputCode !== '' && empty($this->code->pin) && $this->code->status;
    }

    #[Computed()]
    public function invalidPin(): bool
    {
        return ! $this->pinValidity;
    }

    #[Computed()]
    public function urlName(): string
    {
        $parsed_url = parse_url($this->code->value);

        return match ($parsed_url['host']) {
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
            default => $parsed_url['host']
        };
    }

    //    protected function query($value): void
    //    {
    //        $this->inputCode = $value;
    //
    //        //        if ($this->code?->type === 'url') {
    //        //            $this->parseUrlToName();
    //        //        }
    //    }

    protected function rules(): array
    {
        return [
            'inputCode' => [
                'required',
                'min:1',
                'max:17',
                //                function (string $attribute, mixed $value, Closure $fail) {
                //                    $this->query($value);
                //                },
            ],
        ];
    }
}
