<?php

namespace App\MoonShine\Resources;

use App\Models\Order;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\ListOf;
use MoonShine\Laravel\Enums\Action;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\BelongsTo;

/**
 * @extends ModelResource<Order>
 */
class OrderResource extends ModelResource
{
    protected string $model = Order::class;

    protected string $title = 'Бронирования и билеты';

    protected string $column = 'id';

    protected array $with = ['skate.model'];

    protected function activeActions(): ListOf
    {
        return parent::activeActions()
            ->except(Action::CREATE, Action::EDIT, Action::DELETE, Action::MASS_DELETE);
    }

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make('ФИО', 'full_name'),
            Text::make('Телефон', 'phone'),
            Number::make('Часы', 'hours'),
            BelongsTo::make('Коньки', 'skate', resource: new SkateResource()),
            Number::make('Сумма', 'amount'),
            Text::make('Статус', 'status'),
            Text::make('Оплачено', 'paid_at')->nullable(),
        ];
    }

    protected function formFields(): iterable
    {
        return [];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('ФИО', 'full_name'),
            Text::make('Телефон', 'phone'),
            Number::make('Часы аренды', 'hours'),
            BelongsTo::make('Коньки', 'skate', resource: new SkateResource()),
            Number::make('Сумма, ₽', 'amount'),
            Text::make('Статус', 'status'),
            Text::make('ID платежа ЮKassa', 'yookassa_payment_id'),
            Text::make('Оплачено', 'paid_at'),
        ];
    }
}
