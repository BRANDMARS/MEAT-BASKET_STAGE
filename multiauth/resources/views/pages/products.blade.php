@extends('layouts.app')
@php
    $catId = (int) request()->route('id');
    $cat   = $category->firstWhere('id', $catId);
    $title = $cat->name ?? 'Products';
@endphp
@section('title', $title)

@section('content')
    @include('partials.product-list', ['title' => $title, 'catId' => $catId])
@endsection
