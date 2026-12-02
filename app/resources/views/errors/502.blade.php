@extends('errors.layout')
@section('code', '502')
@section('eyebrow', 'Oops — our mistake')
@section('title', 'Something went wrong')
@section('message', 'We hit an unexpected problem and our team has been notified. Please try again in a moment. If it keeps happening, contact us and we will gladly help.')
@section('actions')
<button class="btn primary" onclick="location.reload()">Try again</button><a class="btn" href="/">Back to home</a><a class="btn" href="/contact">Contact us</a>
@endsection
