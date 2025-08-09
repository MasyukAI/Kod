<?php

declare(strict_types=1);

namespace App\Data;

use stdClass;
use App\Models\Kod as KodModel;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Attributes\DataCollectionOf;

final class HubData extends Data
{
    /**
     * @param string $id
     * @param string $name
     * @param string|null $desc
     * @param bool $is_active
     * @param bool $is_test
     * @param string|null $user_id
     * @param string $kod
     * @param string|null $country
     * @param Collection|null $hub
     * @param Collection|null $media
     * @param object|null $hubZone
     */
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
    ) {
    }

    /**
     * Create a HubData object from a KodModel.
     * 
     * @param KodModel $model The Eloquent model to transform
     * @return self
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
                    $presetData = new stdClass();
                    $presetData->id = $hubItem->preset->id;
                    $presetData->sub = $hubItem->preset->sub;
                    $hubItemData->preset = $presetData;
                }
                
                // Always define action property, even if null
                $hubItemData->action = null;
                
                // Handle nested action relation
                if ($hubItem->relationLoaded('action') && $hubItem->action) {
                    $actionData = new stdClass();
                    $actionData->id = $hubItem->action->id;
                    $actionData->kod_id = $hubItem->action->kod_id;
                    $actionData->action_type_id = $hubItem->action->action_type_id;
                    $actionData->is_active = $hubItem->action->is_active;
                    $actionData->value = $hubItem->action->value;
                    
                    // Always define type property, even if null
                    $actionData->type = null;
                    
                    // Handle nested type relation within action
                    if ($hubItem->action->relationLoaded('type') && $hubItem->action->type) {
                        $typeData = new stdClass();
                        $typeData->id = $hubItem->action->type->id;
                        $typeData->action = $hubItem->action->type->action;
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
            $hubZoneData = new stdClass();
            $hubZoneData->kod_id = $model->hubZone->kod_id;
            $hubZoneData->is_avatar = $model->hubZone->is_avatar;
            $hubZoneData->header = $model->hubZone->header;
            $hubZoneData->footer = $model->hubZone->footer;
            $hubZoneData->show_header = $model->hubZone->show_header;
            $hubZoneData->show_footer = $model->hubZone->show_footer;
            $hubZoneData->styles = $model->hubZone->styles;
            
            $data->hubZone = $hubZoneData;
        }

        return $data;
    }
}