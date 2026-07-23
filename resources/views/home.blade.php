@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
@includeIf('partials.hero')

{{-- Info Boxes --}}
@includeIf('partials.info-boxes')

{{-- Popular Categories --}}
@includeIf('partials.popular-categories')

{{-- Popular Products --}}

@includeIf('partials.popular-products')


{{-- Shop & Get More --}}
@includeIf('partials.shop-get-more')

{{-- App Download Section --}}
@includeIf('partials.app-download')

{{-- What's New Section --}}
@includeIf('partials.whats-new')

{{-- VIEW MORE Top Banner --}}
@includeIf('partials.view-more-top')

{{-- Footer --}}
@includeIf('layouts.footer')

@endsection