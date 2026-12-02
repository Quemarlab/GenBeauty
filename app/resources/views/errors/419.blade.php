@extends('errors.layout')
@section('code', '419')
@section('eyebrow', 'A little too long')
@section('title', 'Your session expired')
@section('message', 'For your security this page timed out. Please go back, refresh the page and try again — your details are safe.')
@section('actions')
<button class="btn primary" onclick="history.back()">Go back</button><a class="btn" href="/">Home</a>
@endsection
