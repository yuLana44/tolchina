<?php

namespace App\MoonShine\Resources;

use App\Models\SkateModel;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends ModelResource<SkateModel>
 */
class SkateModelResource extends ModelResource
{
    protected string $model = SkateModel::class;

    protected string $title = 'Модели коньков';

    protected string $column = 'name';

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'name'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Название', 'name')->required(),
            ]),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'name'),
        ];
    }
}
