@extends('errors.layout')

@section('title', '404 - Page Not Found')
@section('code', '404')
@section('badge', 'Error 404 • Page Not Found')
@section('badge_style', 'bg-orange-50 text-orange-700 border-orange-200/80')
@section('headline', 'Page Not Found')

@section('message')
The link you followed may be broken, or the page may have moved. Check the URL, or go back to the homepage for our latest reviews.
@endsection
