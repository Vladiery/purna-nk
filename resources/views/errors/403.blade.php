@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Dibatasi')
@section('message', $exception->getMessage() ?: 'Maaf, akun Anda tidak memiliki izin untuk membuka halaman atau melakukan tindakan ini.')
