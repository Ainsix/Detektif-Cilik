@extends('layouts.app')

{{-- [TEKS] Judul tab browser untuk halaman ini --}}
@section('title', 'Papan Bukti - Klub Detektif Cilik')

@section('content')
    {{-- Memanggil partial papan bukti yang sama, jadi file partial-nya tidak perlu diubah --}}
    @include('partials.papan-bukti')
@endsection
