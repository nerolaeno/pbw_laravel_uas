@extends('layouts.admin')

@section('content')
<div class="page-head">
    <div>
        <div style="font-size:15px;color:#667085;font-weight:600;margin-bottom:8px;">Editor Berita</div>
        <h1>Edit Berita</h1>
        <p>Perbarui isi berita yang sudah terbit agar informasi untuk warga SMA Cakrawala Nusantara tetap akurat, jelas, dan relevan.</p>
    </div>
</div>

@include('admin.berita._form', [
    'formAction' => route('berita.update', $berita->id),
    'method' => 'PUT',
    'submitLabel' => 'Perbarui Berita',
    'berita' => $berita,
])
@endsection
