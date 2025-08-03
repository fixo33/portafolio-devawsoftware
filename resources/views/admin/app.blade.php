@extends('adminlte::page')

@section('title', $page)

@section('content_header')
    <h1>{{ $page }}</h1>
@stop

@section('content')
    <div id="app"></div>
@stop

@section('css')
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
@stop

@section('js')
    {{-- <script> console.log('Hi!'); </script> --}}
            <script type="module" src="{{ mix('js/app.js') }}" defer></script>
@stop

