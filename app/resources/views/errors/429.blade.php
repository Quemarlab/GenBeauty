@extends('errors.layout')
@section('code', '429')
@section('eyebrow', 'Easy there')
@section('title', 'Too many requests')
@section('message', 'We are getting a lot of requests from your connection. Please wait a minute, then try again.')
@section('actions')
<button class="btn primary" onclick="location.reload()">Try again</button><a class="btn" href="/">Home</a>
@endsection
