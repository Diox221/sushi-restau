@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Notre Menu</h1>

    @foreach($categories as $category)
        <div class="mb-5">
            <h2 class="border-bottom pb-2">{{ $category->name }}</h2>
            @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
            @endif

            <div class="row">
                @foreach($category->products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ $product->description }}</p>
                                <p class="card-text fw-bold">{{ number_format($product->price, 2) }} €</p>
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary w-100">Ajouter au panier</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
