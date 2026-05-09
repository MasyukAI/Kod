<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Kod as KodModel;
use App\Models\Preset;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;
use stdClass;

final class KodData extends Data
{
    /**
     * @param  string  $id  The database ID of the Kod
     * @param  string|null  $kod  The kod itself (like 'test123')
     * @param  string|null  $sub  The sub-route if any
     * @param  string|null  $country  The country code if specified
     * @param  string|null  $fullKod  The complete kod (with country prefix and/or sub)
     * @param  string|null  $name  The display name of the Kod
     * @param  string|null  $desc  Optional description of the Kod
     * @param  bool  $is_active  Whether the Kod is active
     * @param  string|null  $is_secure  The security type ('password', 'passcode', or null)
     * @param  bool  $is_test  Whether this is a test Kod
     * @param  bool  $is_premium  Whether this is a premium Kod
     * @param  string|null  $password  Hashed password if is_secure is 'password'
     * @param  string|null  $passcode  Hashed passcode if is_secure is 'passcode'
     * @param  string|null  $user_id  The owner of the Kod
     * @param  int|null  $preset_id  The ID of the associated preset (integer)
     * @param  string|null  $parent_id  The ID of the parent Kod if this is a sub (ULID)
     * @param  string|null  $url  The canonical URL for the Kod
     * @param  object|null  $preset  The preset information if available
     * @param  object|null  $action  The action data (type, value, message)
     * @param  Collection|null  $media  The media collection (e.g., logos)
     */
    public function __construct(
        public string $id,
        public ?string $kod,
        public ?string $sub,
        public ?string $country,
        public ?string $fullKod,
        public ?string $name,
        public ?string $desc,
        public bool $is_active,
        public ?string $is_secure,
        public bool $is_test,
        public bool $is_premium,
        public ?string $password,
        public ?string $passcode,
        public ?string $user_id,
        public ?int $preset_id = null,
        public ?string $parent_id = null,
        public ?string $url = null,
        public ?object $preset = null,
        public ?object $action = null,
        public ?Collection $media = null,
    ) {}

    /**
     * Create a KodData object from a KodModel.
     *
     * @param  KodModel  $model  The Eloquent model to transform
     */
    public static function fromModel(KodModel $model): self
    {
        // Create the full kod representation with proper formatting
        $fullKod = $model->kod;
        if ($model->country) {
            $fullKod = $model->country.'/'.$fullKod;
        }
        if ($model->sub) {
            // For subs, we include only the sub part (after the parent kod)
            $fullKod = $model->kod.'/'.$model->sub;
            // If we have a country code, we need to include it
            if ($model->country) {
                $fullKod = $model->country.'/'.$fullKod;
            }
        }

        // Create canonical URL for the Kod
        $url = 'https://'.config('filament.domain').'/'.$fullKod;

        // Make sure parent_id is cast to string or null
        $parentId = $model->parent_id ? (string) $model->parent_id : null;

        // Create with base properties
        $data = new self(
            id: $model->id,
            kod: $model->kod,
            sub: $model->sub,
            country: $model->country,
            fullKod: $fullKod,
            name: $model->name,
            desc: $model->desc,
            is_active: $model->is_active,
            is_secure: $model->is_secure,
            is_test: $model->is_test,
            is_premium: $model->is_premium ?? false,
            password: $model->password,
            passcode: $model->passcode,
            user_id: $model->user_id,
            preset_id: $model->preset_id ? (int) $model->preset_id : null,
            parent_id: $parentId,
            url: $url,
        );

        // Process the 'preset' relation if loaded
        if ($model->relationLoaded('preset') && $model->preset) {
            /** @var Preset $preset */
            $preset = $model->preset;

            $presetData = new stdClass();
            $presetData->id = $preset->id;
            $presetData->prefix = $preset->prefix;
            $presetData->suffix = $preset->suffix;
            $presetData->sub = $preset->sub;

            $data->preset = $presetData;
        }

        // Process the 'action' relation if loaded
        if ($model->relationLoaded('action') && $model->action) {
            $actionData = new stdClass();
            $actionData->id = $model->action->id;
            $actionData->kod_id = $model->action->kod_id;
            $actionData->action_type_id = $model->action->action_type_id;
            $actionData->is_active = $model->action->is_active;
            $actionData->name = $model->action->name;
            $actionData->value = $model->action->value;
            $actionData->message = $model->action->message;

            // Handle nested type relation within action
            if ($model->action->relationLoaded('type') && $model->action->type) {
                $typeData = new stdClass();
                $typeData->id = $model->action->type->id;
                $typeData->key = $model->action->type->key;
                $typeData->action = $model->action->type->action;
                $typeData->protocol = $model->action->type->protocol;
                $actionData->type = $typeData;
            }

            $data->action = $actionData;
        }

        // Process the 'media' relation if loaded
        if ($model->relationLoaded('media')) {
            // Create a collection of media items
            $mediaCollection = collect();
            foreach ($model->media as $mediaItem) {
                /** @var \Spatie\MediaLibrary\MediaCollections\Models\Media $mediaItem */
                $mediaData = new stdClass();
                $mediaData->model_id = $mediaItem->model_id;
                $mediaData->file_name = $mediaItem->file_name;
                $mediaData->updated_at = $mediaItem->updated_at;
                $mediaData->collection_name = $mediaItem->collection_name;

                $mediaCollection->put($mediaItem->file_name, $mediaData);
            }

            $data->media = $mediaCollection;
        }

        return $data;
    }

    /**
     * Get the URL for the kod based on configuration
     *
     * @return string The full URL to access this kod
     */
    public function getUrl(): string
    {
        return $this->url ?? ('https://'.config('filament.domain').'/'.$this->fullKod);
    }

    /**
     * Get the URL for accessing this kod as a hub
     *
     * @return string The full URL to access this kod as a hub
     */
    public function getHubUrl(): string
    {
        return 'https://'.config('filament.domain').'/@'.$this->fullKod;
    }

    /**
     * Check if the kod is associated with a web action type
     *
     * @return bool True if the kod has a web action type
     */
    public function isWebType(): bool
    {
        return $this->action && isset($this->action->type) && $this->action->type->key === 'web';
    }

    /**
     * Check if the kod is associated with a URL action type
     *
     * @return bool True if the kod has a URL action type
     */
    public function isUrlType(): bool
    {
        return $this->action && isset($this->action->type) && $this->action->type->key === 'url';
    }

    /**
     * Check if the kod is associated with a modal action type
     *
     * @return bool True if the kod has a modal action type
     */
    public function isModalType(): bool
    {
        return $this->action && isset($this->action->type) && $this->action->type->key === 'modal';
    }

    /**
     * Get the appropriate message for display based on authentication status
     *
     * @param  bool  $authenticated  Whether the user is authenticated
     * @param  bool  $nameOnly  Whether to return only the name
     * @return string|null The message or name to display
     */
    public function getMessage(bool $authenticated = false, bool $nameOnly = false): ?string
    {
        if (! $this->action) {
            return null;
        }

        if ($nameOnly) {
            return $authenticated || ! $this->is_secure ? $this->action->name : null;
        }

        if ($this->is_secure && ! $authenticated) {
            return null;
        }

        return $this->action->action_type_id !== 3
            ? $this->action->value
            : tiptap_converter()->asHTML($this->action->message);
    }
}
