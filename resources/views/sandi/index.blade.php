@extends('layouts.app')

{{-- [TEKS] Judul tab browser untuk halaman ini --}}
@section('title', 'Mesin Sandi - Klub Detektif Cilik')

@section('content')
    {{-- Memanggil partial mesin sandi yang sama, jadi file partial-nya tidak perlu diubah --}}
    @include('partials.mesin-sandi')
@endsection
