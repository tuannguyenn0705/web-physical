@extends('errors.layout')

@section('title', ($exception?->getStatusCode() ?? 'Error') . ' - Request Error')
@section('code', $exception?->getStatusCode() ?? 'Error')
@section('badge', 'Status code: ' . ($exception?->getStatusCode() ?? 'Error'))
@section('badge_style', 'bg-gray-100 text-gray-700 border-gray-200')
@section('headline', 'We could not complete this request')

@section('message')
Go back to the homepage, or check the address and try again.
@endsection
