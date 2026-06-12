@extends('layouts.admin')

@section('content')
<div class="page-head">
    <div>
        <div style="font-size:15px;color:#667085;font-weight:600;margin-bottom:8px;">Editor Berita</div>
        <h1>Tambah Berita Baru</h1>
        <p>Lengkapi informasi berita dengan jelas agar mudah dipahami warga SMA Cakrawala Nusantara dan tampil rapi di halaman publik.</p>
    </div>
</div>

@include('admin.berita._form', [
    'formAction' => route('berita.store'),
    'submitLabel' => 'Simpan Berita',
])
@endsection
