@extends('registrations::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('registrations.name') !!}</p>
@endsection
