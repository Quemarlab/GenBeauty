@extends('errors.layout')
@section('code', '404')
@section('eyebrow', 'Lost in the glam')
@section('title', 'We can’t find that page')
@section('message', 'The page you are looking for may have moved, been renamed, or never existed. Let’s get you back to something beautiful.')
@section('actions')
<a class="btn primary" href="/">Back to home</a><a class="btn" href="/book">Book your look</a>
@endsection
