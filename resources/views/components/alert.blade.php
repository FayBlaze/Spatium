@if (session('success'))
    <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
        <x-icon name="check" /> {{ session('success') }}
    </div>
@endif
@if (session('error') || $errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
        <strong>{{ session('error') ?: 'Periksa kembali isian formulir.' }}</strong>
        @if ($errors->any())
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
