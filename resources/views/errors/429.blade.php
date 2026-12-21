@extends('errors.layout')

@section('title', '429 - Too Many Requests')
@section('code', '429')
@section('badge', 'Error 429 • Rate Limit Exceeded')
@section('badge_style', 'bg-rose-50 text-rose-700 border-rose-200/80')
@section('headline', 'Too Many Requests')

@section('message')
We received too many requests from your connection. Please wait a minute and try again.
@endsection
