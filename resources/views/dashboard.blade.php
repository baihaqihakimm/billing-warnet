@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="bg-zinc-900 rounded-lg border border-zinc-800 p-6">
    <h2 class="text-base font-semibold text-zinc-100">Operator aktif: {{ auth()->user()->name }}</h2>
    <p class="text-sm text-zinc-400 mt-1">
        Billing Warnet
    </p>
</div>
@endsection