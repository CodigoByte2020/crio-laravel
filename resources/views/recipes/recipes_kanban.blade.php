@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="border rounded p-4">
        <fieldset class="border rounded p-3">
            <legend class="float-none w-auto px-2 fs-6">Lista de recetas</legend>
            <div class="row justify-content-start mb-4">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text" style="border-right:none; border-radius: 50px 0 0 50px; background-color: #fff;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" class="form-control" placeholder="Buscar receta" 
                            style="border-radius: 0 50px 50px 0; border-left: none;">
                    </div>
                </div>
            </div>

            {{-- Categorías --}}
            <div class="mb-4 text-center">
                <button class="btn btn-primary btn-sm"
                        style="border-radius:20px; padding:4px 16px; margin-right:6px;">
                    Todas
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                        style="border-radius:20px; padding:4px 16px; margin-right:6px;">
                    Platos fuertes
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                        style="border-radius:20px; padding:4px 16px; margin-right:6px;">
                    Postres
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                        style="border-radius:20px; padding:4px 16px; margin-right:6px;">
                    Sopas
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                        style="border-radius:20px; padding:4px 16px; margin-right:6px;">
                    Cremas
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                        style="border-radius:20px; padding:4px 16px;">
                    Jugos
                </button>
            </div>

            {{-- Grid de recetas --}}
            @php
                $recipes = [
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                    ['title' => 'DONUTS', 'desc' => 'Delicioso postre a base de pura leche. Elaborado con leche fresca y los mejores ingredientes.', 'rating' => '4.5',
                    'img' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80'],
                ];
            @endphp

            <div class="row">
                @foreach($recipes as $recipe)
                <div class="col-12 col-sm-6 col-md-4" style="padding: 0 8px 16px;">
                    <div class="card h-100 p-2"
                        style="border:1px solid #ddd; border-radius:6px; overflow:hidden;">

                        <img src="{{ $recipe['img'] }}"
                            class="card-img-top"
                            alt="{{ $recipe['title'] }}"
                            style="height:150px; object-fit:cover;"
                            loading="lazy">

                        <div class="card-body p-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong style="font-size:1.50rem;">{{ $recipe['title'] }}</strong>
                                <span class="text-warning" style="font-size:1.50rem; white-space:nowrap;">
                                    <i class="bi bi-star" style="font-size: 1.50rem;"></i> {{ $recipe['rating'] }}
                                </span>
                            </div>
                            <p class="text-muted mb-2" style="font-size:1rem;">
                                {{ $recipe['desc'] }}
                            </p>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="{{ url('/recipes/detail') }}" class="btn btn-outline-secondary px-3 border-0 text-white" style="background: #ff6c0a;">
                                    VER RECETA
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            {{-- Paginación --}}
            <div class="d-flex justify-content-center align-items-center gap-2 my-3">
                <a href="#" class="btn btn-sm"><i style="font-size: 1.80rem;" class="bi bi-arrow-left-circle-fill"></i></a>
                <span class="small px-4" style="font-size: large;">1, 2, 3</span>
                <a href="#" class="btn btn-sm"><i style="font-size: 1.80rem;" class="bi bi-arrow-right-circle-fill"></i></a>
            </div>
        </fieldset>
    </div>
</div>
@endsection