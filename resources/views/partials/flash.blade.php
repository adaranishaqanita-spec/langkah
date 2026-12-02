@if (session('success'))
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-success/20 bg-success-soft px-4 py-3 text-sm text-success" role="status">
        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" />
        <p>{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger" role="alert">
        <x-icon name="x" class="mt-0.5 h-4 w-4 shrink-0" />
        <p>{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any() && ! request()->routeIs('login') && ! request()->routeIs('register'))
    <div class="mb-5 rounded-lg border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger" role="alert">
        <p class="font-semibold">Periksa kembali data yang kamu masukkan.</p>
        <ul class="mt-1.5 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
