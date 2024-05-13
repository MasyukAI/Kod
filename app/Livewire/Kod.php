<?php

namespace App\Livewire;

use App\Models\Code;
use Closure;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Kod extends Component
{
    public ?Code $code = null;

    public string $inputCode = '';

    public bool $status = false;

    public string $type = '';

    public bool $passcode = false;

    public string $urlName = '';

    public string $message = '';

    public $submit = false;

    public string $inputType = 'code';

    public ?bool $passcodeValidity = true;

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
            if (! empty($this->code->passcode)) {
                $this->inputType = 'passcode';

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

        $this->inputType = 'code';

        $this->inputCode = '';

        $this->dispatch('open-modal', id: 'message-dialog');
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
        $this->resetCode();

        if ($this->inputCode !== '') {
            $this->validate();
        }
    }

    public function resetCode(): void
    {
        $this->reset(['code', 'status', 'submit']);
    }

    public function handlePasscode($passcode): void
    {
        //$this->reset('inputCode');

        //$this->inputType = 'code';

        $passcode = implode('', $passcode);

        if (Hash::check($passcode, $this->code->passcode)) {
            $this->dispatch('resetPasscodeValidityAfterDelay');
            $this->reset('inputCode');
            $this->inputType = 'code';
            $this->execute();
        } else {
            $this->passcodeValidity = false;
            $this->dispatch('resetPasscodeValidityAfterDelay');

            return;
        }
    }

    #[Computed()]
    public function invalidCode(): bool
    {
        return $this->code === null && $this->inputCode !== '' && $this->submit === true;
    }

    #[Computed()]
    public function validCode(): bool
    {
        return $this->code !== null && $this->inputCode !== '' && $this->passcode === false && $this->status === true;
    }

    #[Computed()]
    public function invalidPasscode(): bool
    {
        return ! $this->passcodeValidity;
    }

    protected function rules(): array
    {
        return [
            'inputCode' => [
                'required',
                'min:1',
                'max:17',
                function (string $attribute, mixed $value, Closure $fail) {
                    $this->queryCode($value);
                },
            ],
        ];
    }

    protected function queryCode($inputCode): void
    {
        $this->code = Code::withoutGlobalScopes()->where('code', $inputCode)->first();

        if ($this->code) {
            $this->type = $this->code->type;
            $this->passcode = ! empty($this->code->passcode);

            if ($this->type === 'url') {
                $this->parseUrlToName();
            } elseif ($this->type === 'message') {
                $this->message = $this->code->value;
            }

            $this->status = $this->code->status;
        }
    }

    protected function parseUrlToName(): void
    {
        $parsedUrl = parse_url($this->code->value);

        match ($parsedUrl['host']) {
            'www.google.com', 'google.com' => $this->urlName = 'Google',
            'www.bing.com', 'bing.com' => $this->urlName = 'Bing',
            'www.yahoo.com', 'yahoo.com' => $this->urlName = 'Yahoo',
            'www.duckduckgo.com', 'duckduckgo.com' => $this->urlName = 'DuckDuckGo',
            'www.wikipedia.org', 'wikipedia.org' => $this->urlName = 'Wikipedia',
            'www.x.com', 'x.com' => $this->urlName = 'X',
            'www.youtube.com', 'youtube.com' => $this->urlName = 'YouTube',
            'www.facebook.com', 'facebook.com' => $this->urlName = 'Facebook',
            'www.instagram.com', 'instagram.com' => $this->urlName = 'Instagram',
            'www.twitter.com', 'twitter.com' => $this->urlName = 'Twitter',
            'www.tiktok.com', 'tiktok.com' => $this->urlName = 'TikTok',
            'www.linkedin.com', 'linkedin.com' => $this->urlName = 'LinkedIn',
            'www.whatsapp.com', 'whatsapp.com' => $this->urlName = 'WhatsApp',
            'www.telegram.com', 'telegram.com' => $this->urlName = 'Telegram',
            'www.discord.com', 'discord.com' => $this->urlName = 'Discord',
            'www.zoom.com', 'zoom.com' => $this->urlName = 'Zoom',
            'www.meet.google.com', 'meet.google.com' => $this->urlName = 'Google Meet',
            'www.meet.jit.si', 'meet.jit.si' => $this->urlName = 'Jitsi Meet',
            'www.skype.com', 'skype.com' => $this->urlName = 'Skype',
            'www.microsoft.com', 'microsoft.com' => $this->urlName = 'Microsoft',
            'www.apple.com', 'apple.com' => $this->urlName = 'Apple',
            'www.android.com', 'android.com' => $this->urlName = 'Android',
            'www.github.com', 'github.com' => $this->urlName = 'GitHub',
            'www.gitlab.com', 'gitlab.com' => $this->urlName = 'GitLab',
            'www.bitbucket.com', 'bitbucket.com' => $this->urlName = 'Bitbucket',
            'www.docker.com', 'docker.com' => $this->urlName = 'Docker',
            'www.kubernetes.com', 'kubernetes.com' => $this->urlName = 'Kubernetes',
            'www.wordpress.com', 'wordpress.com' => $this->urlName = 'WordPress',
            'www.shopify.com', 'shopify.com' => $this->urlName = 'Shopify',
            'www.wix.com', 'wix.com' => $this->urlName = 'Wix',
            'www.squarespace.com', 'squarespace.com' => $this->urlName = 'Squarespace',
            'www.blogger.com', 'blogger.com' => $this->urlName = 'Blogger',
            'www.tumblr.com', 'tumblr.com' => $this->urlName = 'Tumblr',
            'www.medium.com', 'medium.com' => $this->urlName = 'Medium',
            'www.substack.com', 'substack.com' => $this->urlName = 'Substack',
            'www.patreon.com', 'patreon.com' => $this->urlName = 'Patreon',
            'www.onlyfans.com', 'onlyfans.com' => $this->urlName = 'OnlyFans',
            'apps.apple.com' => $this->urlName = 'Apple App Store',
            'play.google.com' => $this->urlName = 'Google Play Store',
            default => $this->urlName = $parsedUrl['host']
        };
    }
}
