<?php

declare(strict_types=1);

namespace App\Tables\Columns;

use Filament\Support\Enums\IconSize;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Arr;
use Illuminate\Support\Js;
use Illuminate\View\ComponentAttributeBag;
use Filament\Support\View\Components\ToggleComponent;
use Filament\Support\Facades\FilamentAsset;
use Filament\Tables\Table;

use function Filament\Support\generate_icon_html;
use function Filament\Support\get_component_color_classes;

final class ToggleSizeable extends ToggleColumn
{
    public function toEmbeddedHtml(): string
    {
        $offColor = $this->getOffColor() ?? 'gray';
        $offIcon = $this->getOffIcon();
        $onColor = $this->getOnColor() ?? 'primary';
        $onIcon = $this->getOnIcon();
        $state = (bool) $this->getState();

        $attributes = (new ComponentAttributeBag)
            ->merge([
                'x-load' => true,
                'x-load-src' => FilamentAsset::getAlpineComponentSrc('columns/toggle', 'filament/tables'),
                'x-data' => 'toggleTableColumn({
                    name: ' . Js::from($this->getName()) . ',
                    recordKey: ' . Js::from($this->getRecordKey()) . ',
                    state: ' . Js::from($state) . ',
                })',
                'x-tooltip' => filled($tooltip = $this->getTooltip($state))
                    ? '{
                        content: ' . Js::from($tooltip) . ',
                        theme: $store.theme,
                    }'
                    : null,
            ], escape: false)
            ->class([
                'fi-ta-toggle',
                ((($alignment = $this->getAlignment()) instanceof Alignment) ? "fi-align-{$alignment->value}" : (is_string($alignment) ? $alignment : '')),
                'fi-inline' => $this->isInline(),
                'scale-125' => true, // Added to scale up the entire toggle component
            ]);

        $buttonAttributes = (new ComponentAttributeBag)
            ->merge([
                'disabled' => $this->isDisabled(),
                'wire:loading.attr' => 'disabled',
                'wire:target' => implode(',', Table::LOADING_TARGETS),
            ], escape: false)
            ->class([
                'fi-toggle',
                'w-11 h-6' => true, // Increased width and height for larger toggle
            ]);

        ob_start(); ?>

        <div
            wire:ignore.self
            <?= $attributes->toHtml() ?>
        >
            <input type="hidden" value="<?= $state ? 1 : 0 ?>" x-ref="serverState" />

            <div
                x-bind:aria-checked="state?.toString()"
                x-on:click="if (! $el.hasAttribute('disabled')) state = ! state"
                x-bind:class="state ? '<?= Arr::toCssClasses([
                    'fi-toggle-on',
                    ...get_component_color_classes(ToggleComponent::class, $onColor),
                ]) ?>' : '<?= Arr::toCssClasses([
                    'fi-toggle-off',
                    ...get_component_color_classes(ToggleComponent::class, $offColor),
                ]) ?>'"
                <?php if ($state) { ?> x-cloak <?php } ?>
                x-tooltip="
                    error === undefined
                        ? false
                        : {
                            content: error,
                            theme: $store.theme,
                        }
                "
                role="switch"
                <?= $buttonAttributes->toHtml() ?>
            >
                <div>
                    <div aria-hidden="true">
                        <?= generate_icon_html($offIcon, size: IconSize::Medium)?->toHtml() ?>
                    </div>

                    <div aria-hidden="true">
                        <?= generate_icon_html($onIcon, size: IconSize::Medium)?->toHtml() ?>
                    </div>
                </div>
            </div>

            <?php if ($state) { ?>
                <div
                    x-cloak="inline-flex"
                    wire:ignore
                    class="<?= Arr::toCssClasses([
                        'fi-toggle fi-toggle-on fi-hidden',
                        ...get_component_color_classes(ToggleComponent::class, $onColor),
                    ]) ?>"
                >
                    <div>
                        <div aria-hidden="true"></div>

                        <div aria-hidden="true">
                            <?= generate_icon_html($onIcon, size: IconSize::Medium)?->toHtml() ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <?php return ob_get_clean();
    }
}