{{-- Banner notifikasi dari session: success (hijau), error (merah), status (info) --}}
@if (session('success'))
    <x-alert variant="success">{{ session('success') }}</x-alert>
@endif

@if (session('status'))
    <x-alert variant="info">{{ session('status') }}</x-alert>
@endif

@if (session('error'))
    <x-alert variant="danger">{{ session('error') }}</x-alert>
@endif
