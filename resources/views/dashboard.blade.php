@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="alert alert-info mb-0">Halo, {{ auth()->user()->name }}. Dashboard lengkap dibuat di tahap 9.</div>
@endsection