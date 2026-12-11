@extends('layouts.app')
@php
    $subId = (int) request()->route('id');
    $sub   = $sliderows->firstWhere('id', $subId);
    $cat   = $sub ? $category->firstWhere('id', $sub->cid) : null;
    $title = $sub->name ?? 'Products';
@endphp
@section('title', $title)

@section('content')
    @include('partials.product-list', ['title' => $title, 'catId' => $cat->id ?? null, 'activeSub' => $subId])
@endsection
