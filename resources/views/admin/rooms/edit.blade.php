@extends('layouts.admin')

@section('title', 'Ubah Ruangan')
@section('header', 'Ubah Ruangan')

@section('content')
<form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="sp-editor bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-5 max-w-4xl">
    @csrf
    <p class="text-sm text-slate-600"><span class="font-bold text-rose-700">*</span> Wajib diisi</p>
    @method('PUT')
    @include('admin.rooms._form')
    <div class="sp-actions flex flex-wrap gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="check" /> Perbarui</button>
        <a href="{{ route('admin.rooms.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
