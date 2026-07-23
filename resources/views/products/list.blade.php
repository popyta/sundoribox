@extends('layouts.app')

@section('content')
<div class="container py-6">

    <h2 class="text-2xl font-bold mb-4">{{ $category->name }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        @include('components.product-card', ['product' => $product])
        @endforeach
    </div>

</div>
@endsection