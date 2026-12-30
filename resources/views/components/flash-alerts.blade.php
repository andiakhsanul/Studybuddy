@if (session('success'))
    <div class="sb-alert sb-alert-success" role="status">
        <x-icon name="check-circle" :size="18" />
        <div class="sb-alert-body">{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="sb-alert sb-alert-danger" role="alert">
        <x-icon name="alert-circle" :size="18" />
        <div class="sb-alert-body">{{ session('error') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="sb-alert sb-alert-danger" role="alert">
        <x-icon name="alert-circle" :size="18" />
        <div class="sb-alert-body">
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
