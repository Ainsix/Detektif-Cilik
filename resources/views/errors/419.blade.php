@extends('errors.layout')

@section('code', '419')
@section('stamp', 'SESI HABIS')
@section('title', 'Sesi penyelidikanmu sudah berakhir')
@section('message', 'Halaman terlalu lama dibiarkan terbuka sehingga sesinya kedaluwarsa. Muat ulang halaman, lalu kirim
    ulang formulirmu.')
@section('secret', '[PESAN RAHASIA: data yang kamu isi mungkin perlu diketik ulang]')
@section('secondary')
    <button class="btn btn-dark" type="button" onclick="location.reload()">Muat ulang halaman</button>
@endsection
