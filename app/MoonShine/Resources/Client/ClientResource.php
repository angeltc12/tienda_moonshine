<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client;

use App\Models\Client;

use MoonShine\Laravel\Resources\ModelResource;

// Métrica compatible con tu estilo en MoonShine 4.0.9
use MoonShine\UI\Components\Metrics\Wrapped\ValueMetric;

use App\MoonShine\Resources\Client\Pages\ClientIndexPage;
use App\MoonShine\Resources\Client\Pages\ClientFormPage;
use App\MoonShine\Resources\Client\Pages\ClientDetailPage;

class ClientResource extends ModelResource
{
    protected string $model = Client::class;

    protected string $title = 'Clientes';

    /**
     * CAMPO PRINCIPAL
     */
    public string $titleField = 'name';

    /**
     * CAMPOS POR LOS QUE SE PUEDE BUSCAR
     */
    public array $search = ['id', 'name', 'email', 'phone'];

    /**
     * ORDEN POR DEFECTO
     */
    public array $sort = ['id' => 'asc'];

    /**
     * ACTIVAR POLICIES 
     */
    protected bool $withPolicy = true;

    /**
     * Si quieres precarga automática de relaciones
     */
    protected bool $isWith = true;

    /**
     * IMPORTANTE:
     * Como ya defines fields/filters en tus Pages,
     * aquí dejamos vacío para evitar duplicación.
     */
    public function fields(): iterable
    {
        return [];
    }

    /**
     * MÉTRICAS EN EL RECURSO (opcional)
     * Si tu versión no las muestra aquí, no rompe nada.
     */
    public function metrics(): array
    {
        return [
            ValueMetric::make('Total Clientes')
                ->value(fn () => Client::count())
                ->icon('users'),
        ];
    }

    /**
     * REGISTRO DE PÁGINAS CRUD
     */
    public function pages(): array
    {
        return [
            ClientIndexPage::class,
            ClientFormPage::class,
            ClientDetailPage::class,
        ];
    }
}
