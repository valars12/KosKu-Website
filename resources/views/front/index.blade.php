@extends('layouts.front.app')
@section('description')
  KosKu, cari kos dan apartement makin mudah hanya di KosKu. aplikasi pencari kos di indonesia.
@endsection
@section('title')
  Selamat Datang di KosKu
@endsection


@section('content')
  @include('front.banner')

  @if ($promo->count() > 0)
    @include('front.sliderCard')
  @endif

  @include('front.cardContent')

  @include('front.byKota')

@endsection
