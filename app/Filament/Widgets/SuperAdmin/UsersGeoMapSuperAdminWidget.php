<?php

namespace App\Filament\Widgets;

use InfinityXTech\FilamentWorldMapWidget\Enums\Map;
use InfinityXTech\FilamentWorldMapWidget\Widgets\WorldMapWidget;

class UsersGeoMapSuperAdminWidget extends WorldMapWidget
{
    public function heading(): string
    {
        return 'Global Users';
    }

    public function stats(): array
    {
        return [
            // 'US' => 35000,
            // 'CA' => 12000,
            // 'GB' => 8500,
            // 'FR' => 6000,
            // 'DE' => 4500,
        ];
    }

    public function map(): Map|string
    {
        return Map::WORLD;
    }

    public function color(): array
    {
        return [124, 58, 237];
    }

    public function additionalOptions(): array
    {
        return [
            'backgroundColor' => 'transparent',
            'zoomOnScroll' => true,
            'zoomButtons' => true,
            'zoomOnScrollSpeed' => 2,
            'zoomMax' => 12,
            'zoomMin' => 1,
            'showTooltip' => true,
            'showLabels' => false,
            'draggable' => true,
            'regionsSelectable' => true,
            'regionStyle' => [
                'initial' => [
                    'stroke' => '#FFFFFF',
                    'strokeWidth' => 0.5,
                ],
                'hover' => [
                    'fill' => '#A78BFA',
                ],
                'selected' => [
                    'fill' => '#5B21B6',
                ],
            ],
        ];
    }
}
