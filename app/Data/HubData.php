<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Action;
use App\Models\ActionType;
use App\Models\HubZone;
use App\Models\Kod as KodModel;
use App\Models\Preset;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;
use stdClass;

final class HubData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $desc,
        public bool $is_active,
        public bool $is_test,
        public ?string $user_id,
        public string $kod,
        public ?string $country,
        public ?Collection $hub = null,
        public ?Collection $media = null,
        public ?object $hubZone = null,
    ) {}

    /**
     * Create a HubData object from a KodModel.
     *
     * @param  KodModel  $model  The Eloquent model to transform
     */
    public static function fromModel(KodModel $model): self
    {
        // Create with base properties
        $data = new self(
            id: $model->id,
            name: $model->name,
            desc: $model->desc,
            is_active: $model->is_active,
            is_test: $model->is_test,
            user_id: $model->user_id,
            kod: $model->kod,
            country: $model->country
        );

        // Process the 'hub' relation if loaded
        if ($model->relationLoaded('hub')) {
            $hubCollection = collect();

            foreach ($model->hub as $hubItem) {
                /** @var KodModel $hubItem */
                $hubItemData = new stdClass();
                $hubItemData->id = $hubItem->id;
                $hubItemData->kod = $hubItem->kod;
                $hubItemData->sub = $hubItem->sub;
                $hubItemData->name = $hubItem->name;
                $hubItemData->parent_id = $hubItem->parent_id;
                $hubItemData->preset_id = $hubItem->preset_id;

                // Always define preset property, even if null
                $hubItemData->preset = null;

                // Handle nested preset relation
                if ($hubItem->relationLoaded('preset') && $hubItem->preset) {
                    /** @var Preset $preset */
                    $preset = $hubItem->preset;

                    $presetData = new stdClass();
                    $presetData->id = $preset->id;
                    $presetData->sub = $preset->sub;
                    $hubItemData->preset = $presetData;
                }

                // Always define action property, even if null
                $hubItemData->action = null;

                // Handle nested action relation
                if ($hubItem->relationLoaded('action') && $hubItem->action) {
                    /** @var Action $action */
                    $action = $hubItem->action;

                    $actionData = new stdClass();
                    $actionData->id = $action->id;
                    $actionData->kod_id = $action->kod_id;
                    $actionData->action_type_id = $action->action_type_id;
                    $actionData->is_active = $action->is_active;
                    $actionData->value = $action->value;

                    // Always define type property, even if null
                    $actionData->type = null;

                    // Handle nested type relation within action
                    if ($action->relationLoaded('type') && $action->type) {
                        /** @var ActionType $actionType */
                        $actionType = $action->type;

                        $typeData = new stdClass();
                        $typeData->id = $actionType->id;
                        $typeData->action = $actionType->action;
                        $actionData->type = $typeData;
                    }

                    $hubItemData->action = $actionData;
                }

                $hubCollection->push($hubItemData);
            }

            $data->hub = $hubCollection;
        }

        // Process the 'media' relation if loaded
        if ($model->relationLoaded('media')) {
            // Reindex media by file_name for consistency with the original code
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

        // Process the 'hubZone' relation if loaded
        if ($model->relationLoaded('hubZone') && $model->hubZone) {
            /** @var HubZone $hubZone */
            $hubZone = $model->hubZone;

            $hubZoneData = new stdClass();
            $hubZoneData->kod_id = $hubZone->kod_id;
            $hubZoneData->is_avatar = $hubZone->is_avatar;
            $hubZoneData->header = $hubZone->header;
            $hubZoneData->footer = $hubZone->footer;
            $hubZoneData->show_header = $hubZone->show_header;
            $hubZoneData->show_footer = $hubZone->show_footer;
            $hubZoneData->styles = $hubZone->styles;

            $data->hubZone = $hubZoneData;
        }

        return $data;
    }
}
