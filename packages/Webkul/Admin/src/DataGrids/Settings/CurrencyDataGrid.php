<?php

namespace Webkul\Admin\DataGrids\Settings;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class CurrencyDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('currencies')
            ->addSelect(
                'currencies.id',
                'currencies.code',
                'currencies.name',
                'currencies.symbol',
                'currencies.decimals',
                'currencies.group_separator',
                'currencies.decimal_separator',
                'currencies.status',
                'currencies.created_at',
            );

        $this->addFilter('id', 'currencies.id');
        $this->addFilter('code', 'currencies.code');
        $this->addFilter('name', 'currencies.name');
        $this->addFilter('status', 'currencies.status');
        $this->addFilter('created_at', 'currencies.created_at');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('admin::app.settings.currencies.index.datagrid.id'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'code',
            'label' => trans('admin::app.settings.currencies.index.datagrid.code'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'name',
            'label' => trans('admin::app.settings.currencies.index.datagrid.name'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'symbol',
            'label' => trans('admin::app.settings.currencies.index.datagrid.symbol'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'decimals',
            'label' => trans('admin::app.settings.currencies.index.datagrid.decimal'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('admin::app.settings.currencies.index.datagrid.status'),
            'type' => 'boolean',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => trans('admin::app.settings.currencies.index.datagrid.created-at'),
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
        if (bouncer()->hasPermission('settings.other_settings.currencies.edit')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('admin::app.settings.currencies.index.datagrid.edit'),
                'method' => 'GET',
                'url' => fn ($row) => route('admin.settings.currencies.edit', $row->id),
            ]);

            $this->addAction([
                'index' => 'toggle_status',
                'icon' => 'icon-stats-up',
                'title' => trans('admin::app.settings.currencies.index.datagrid.toggle-status'),
                'method' => 'PATCH',
                'url' => fn ($row) => route('admin.settings.currencies.toggle-status', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('settings.other_settings.currencies.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('admin::app.settings.currencies.index.datagrid.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.settings.currencies.delete', $row->id),
            ]);
        }
    }
}
