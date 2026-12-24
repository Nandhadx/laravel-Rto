@extends('layouts.error')

@section('code', __($exception->getStatusCode()))
@section('title', __($exception->getMessage()))

@section('image')
    <div style="background-image: url({{ asset('/svg/3xx.svg') }});" class="absolute pin bg-cover bg-no-repeat md:bg-left lg:bg-center">
    </div>
@endsection

@section('message', __($exception->getMessage()))
