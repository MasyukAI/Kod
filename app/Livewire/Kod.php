<?php

namespace App\Livewire;

use App\Models\Code;
use Closure;
use Illuminate\View\View;
use Livewire\Component;

class Kod extends Component
{
    public ?Code $code = null;

    public string $codeString = '';

    public string $url = '';

    protected $submit = false;

    protected function rules(): array
    {
        return [
            'codeString' => [
                'required',
                'min:1',
                'max:17',
                function (string $attribute, mixed $value, Closure $fail) {
                    $this->queryCode($value);
                },
            ],
        ];
    }

    protected function queryCode($codeString) : void
    {
        $this->code = Code::withoutGlobalScopes()->where('code', $codeString)->first();

        $this->parseUrl();
    }

    public function mount($codeString = ''): void
    {
        $this->codeString = $this->sanitize($codeString);

        if ($this->codeString !== '') {
            $this->validate();
        }
        // Track the code used directly as links

        $this->handle();
    }

    protected function sanitize(string $codeString): string
    {
        return str_replace(' ', '', $codeString);
    }

    public function search(): void
    {
        // track the code used as search

        $this->handle();
    }

    protected function handle(): void
    {
        if ($this->code === null) {
            $this->submit = true;
        } elseif ($this->code->status) {
            $this->execute();
        } else {
            $this->addError('codeString', 'The code is not active');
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

        redirect($this->code->value);
    }

    protected function displayMessage(): void
    {
        // Tracking the code used to display message

        $this->openMessageDialog();
    }

    public function updatedCodeString(): void
    {
        $this->resetValidation();

        if ($this->codeString !== '') {
            $this->validate();
        }
    }

    protected function openMessageDialog(): void
    {
        $this->dispatch('open-modal', id: 'message-dialog');
    }

    public function render(): View
    {
        $invalid = $this->code === null && $this->codeString !== '' && $this->submit === true;

        return view('livewire.kod', compact('invalid'));
    }

    /**
     * @return void
     */
    protected function parseUrl(): void
    {
        if ($this->code !== null && $this->code->type === 'url') {
            $parsedUrl = parse_url($this->code->value);

            match ($parsedUrl['host']) {
                'www.google.com' => $this->url = 'Google',
                'www.bing.com' => $this->url = 'Bing',
                'www.yahoo.com' => $this->url = 'Yahoo',
                'www.duckduckgo.com' => $this->url = 'DuckDuckGo',
                'www.wikipedia.org' => $this->url = 'Wikipedia',
                'www.x.com' => $this->url = 'X',
                'www.youtube.com' => $this->url = 'YouTube',
                'www.facebook.com' => $this->url = 'Facebook',
                'www.instagram.com' => $this->url = 'Instagram',
                'www.twitter.com' => $this->url = 'Twitter',
                'www.tiktok.com' => $this->url = 'TikTok',
                'www.linkedin.com' => $this->url = 'LinkedIn',
                'www.whatsapp.com' => $this->url = 'WhatsApp',
                'www.telegram.com' => $this->url = 'Telegram',
                'www.discord.com' => $this->url = 'Discord',
                'www.zoom.com' => $this->url = 'Zoom',
                'www.meet.google.com' => $this->url = 'Google Meet',
                'www.meet.jit.si' => $this->url = 'Jitsi Meet',
                'www.skype.com' => $this->url = 'Skype',
                'www.microsoft.com' => $this->url = 'Microsoft',
                'www.apple.com' => $this->url = 'Apple',
                'www.android.com' => $this->url = 'Android',
                'www.github.com' => $this->url = 'GitHub',
                'www.gitlab.com' => $this->url = 'GitLab',
                'www.bitbucket.com' => $this->url = 'Bitbucket',
                'www.docker.com' => $this->url = 'Docker',
                'www.kubernetes.com' => $this->url = 'Kubernetes',
                'www.wordpress.com' => $this->url = 'WordPress',
                'www.shopify.com' => $this->url = 'Shopify',
                'www.wix.com' => $this->url = 'Wix',
                'www.squarespace.com' => $this->url = 'Squarespace',
                'www.blogger.com' => $this->url = 'Blogger',
                'www.tumblr.com' => $this->url = 'Tumblr',
                'www.medium.com' => $this->url = 'Medium',
                'www.substack.com' => $this->url = 'Substack',
                'www.patreon.com' => $this->url = 'Patreon',
                'www.onlyfans.com' => $this->url = 'OnlyFans',
                'apps.apple.com' => $this->url = 'Apple App Store',
                'play.google.com' => $this->url = 'Google Play Store',
                default => $this->url = $parsedUrl['scheme'].'://'.$parsedUrl['host']
            };
        }
    }
}
