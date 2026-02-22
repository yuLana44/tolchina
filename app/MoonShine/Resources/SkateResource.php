<?php

namespace App\MoonShine\Resources;

use App\Models\Skate;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;

/**
 * @extends ModelResource<Skate>
 */
class SkateResource extends ModelResource
{
    protected string $model = Skate::class;

    protected string $title = 'Коньки';

    protected string $column = 'id';

    protected array $with = ['model'];

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Модель', 'model', resource: new SkateModelResource()),
            Number::make('Размер', 'size'),
            Number::make('Количество', 'quantity'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Модель', 'model', resource: new SkateModelResource())->required(),
                Number::make('Размер', 'size')->required()->min(1)->max(50),
                Number::make('Количество', 'quantity')->required()->min(0),
            ]),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Модель', 'model', resource: new SkateModelResource()),
            Number::make('Размер', 'size'),
            Number::make('Количество', 'quantity'),
        ];
    }
}
