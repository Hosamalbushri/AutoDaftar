<?php

namespace Webkul\Admin\DataGrids\Settings;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class ExchangeRateDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('currency_exchange_rates as e')
            ->leftJoin('currencies as s', 's.id', '=', 'e.source_currency_id')
            ->leftJoin('currencies as t', 't.id', '=', 'e.target_currency_id')
            ->addSelect(
                'e.id',
                'e.source_currency_id',
                'e.target_currency_id',
                'e.rate',
                's.code as source_code',
                't.code as target_code',
                'e.created_at',
            );

        $this->addFilter('id', 'e.id');
        $this->addFilter('rate', 'e.rate');
        $this->addFilter('source_code', 's.code');
        $this->addFilter('target_code', 't.code');
        $this->addFilter('created_at', 'e.created_at');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('admin::app.settings.exchange-rates.index.datagrid.id'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'source_code',
            'label' => trans('admin::app.settings.exchange-rates.index.datagrid.source'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'target_code',
            'label' => trans('admin::app.settings.exchange-rates.index.datagrid.target'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'rate',
            'label' => trans('admin::app.settings.exchange-rates.index.datagrid.rate'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => trans('admin::app.settings.exchange-rates.index.datagrid.created-at'),
            'type' => 'date',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
            'filterable_type' => 'date_range',
            'closure' => fn ($row) => core()->formatDate($row->created_at),
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('settings.other_settings.exchange_rates.edit')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('admin::app.settings.exchange-rates.index.datagrid.edit'),
                'method' => 'GET',
                'url' => fn ($row) => route('admin.settings.exchange-rates.edit', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('settings.other_settings.exchange_rates.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('admin::app.settings.exchange-rates.index.datagrid.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.settings.exchange-rates.delete', $row->id),
            ]);
        }
    }
}
