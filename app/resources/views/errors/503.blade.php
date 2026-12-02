@extends('errors.layout')
@section('code', '503')
@section('eyebrow', 'Back very soon')
@section('title', 'We’re polishing things up')
@section('message', 'GenBeauty is briefly offline for maintenance. We will be back in just a few minutes — thank you for your patience.')
@section('actions')
<button class="btn primary" onclick="location.reload()">Check again</button>
@endsection
