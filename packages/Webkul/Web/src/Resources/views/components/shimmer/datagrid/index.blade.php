@props(['isMultiRow' => false])

<div>
    <x-web::shimmer.datagrid.toolbar />

    <div class="mt-8 flex overflow-x-auto rounded-xl border">
        <div class="w-full">
            <div class="table-responsive box-shadow grid w-full overflow-hidden rounded bg-white">
                <x-web::shimmer.datagrid.table.head :isMultiRow="$isMultiRow" />

                <x-web::shimmer.datagrid.table.body :isMultiRow="$isMultiRow" />

                <x-web::shimmer.datagrid.table.footer />
            </div>
        </div>
    </div>
</div>
