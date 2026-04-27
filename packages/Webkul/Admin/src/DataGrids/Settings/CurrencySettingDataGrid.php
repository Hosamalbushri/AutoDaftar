<?php

namespace Webkul\Admin\DataGrids\Settings;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class CurrencySettingDataGrid extends DataGrid
{
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('currency_settings as s')
            ->leftJoin('currencies as cb', 'cb.id', '=', 's.base_currency_id')
            ->addSelect(
                's.id',
                's.base_currency_id',
                's.status',
                'cb.code as base_code',
                's.created_at',
            );

        $this->addFilter('id', 's.id');
        $this->addFilter('base_code', 'cb.code');
        $this->addFilter('status', 's.status');
        $this->addFilter('created_at', 's.created_at');

        return $queryBuilder;
    }

    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('admin::app.settings.currency-settings.index.datagrid.id'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'base_code',
            'label' => trans('admin::app.settings.currency-settings.index.datagrid.base'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('admin::app.settings.currency-settings.index.datagrid.status'),
            'type' => 'boolean',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => trans('admin::app.settings.currency-settings.index.datagrid.created-at'),
            'type' => 'date',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
            'filterable_type' => 'date_range',
            'closure' => fn ($row) => core()->formatDate($row->created_at),
        ]);
    }

    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('settings.other_settings.currency_settings.edit')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('admin::app.settings.currency-settings.index.datagrid.edit'),
                'method' => 'GET',
                'url' => fn ($row) => route('admin.settings.currency-settings.edit', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('settings.other_settings.currency_settings.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('admin::app.settings.currency-settings.index.datagrid.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.settings.currency-settings.delete', $row->id),
            ]);
        }
    }
}
