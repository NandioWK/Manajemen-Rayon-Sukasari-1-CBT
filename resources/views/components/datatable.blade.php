{{--
  <x-datatable id="tbl" :url="route(...)" :columns="[['data'=>'name','title'=>'Nama'], ['data'=>'aksi','title'=>'Aksi','orderable'=>false,'html'=>true]]" filters="#filter-form" />
--}}
@props(['id', 'url', 'columns', 'filters' => null, 'order' => [[0, 'asc']], 'pageLength' => 10])

<div class="p-4">
    <table id="{{ $id }}" class="display w-full" aria-label="Tabel data"></table>
</div>

@once
    @push('scripts')
        @vite('resources/js/datatable.js')
    @endpush
@endonce

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.initDataTable(@js('#'.$id), {
                url: @js($url),
                columns: @js($columns),
                filterForm: @js($filters),
                order: @js($order),
                pageLength: @js($pageLength),
            });
        });
    </script>
@endpush
