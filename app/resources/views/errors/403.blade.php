@extends('errors.layout')
@section('code', '403')
@section('eyebrow', 'Just for the team')
@section('title', 'This area is private')
@section('message', 'You do not have permission to open this page. If you think this is a mistake, please sign in with the right account or contact us.')
@section('actions')
<a class="btn primary" href="/">Back to home</a><a class="btn" href="/login">Sign in</a>
@endsection
