@extends('layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('description', $page->meta_description)
@section('content')
<x-page-hero :title="$page->title" />
@include('partials.blocks', ['blocks' => $page->blocks ?? []])
@endsection
