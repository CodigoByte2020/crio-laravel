@extends('layouts.app')

@push('styles')
    <style>
        .pagination .page-link {
            color: #007bff;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid container-md mt-4 px-3 px-md-4">

        {{-- Buscador --}}
        <form method="GET" action="{{ route('recipes.kanban') }}">
            <div class="input-group mt-5 mb-3 pt-3 px-2 px-md-5">
                <span class="input-group-text"
                    style="border-right: none; border-radius: 2rem 0 0 2rem; background-color: #fff;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                    style="border-radius: 0; border-left: none;">
                <button type="submit" class="btn btn-outline-secondary" style="border-radius: 0 2rem 2rem 0;">
                    Buscar
                </button>
            </div>
        </form>

        {{-- Filtro por categorías --}}
        <div class="mb-4 d-flex flex-wrap justify-content-center">
            <a href="{{ route('recipes.kanban') }}" class="btn btn-sm btn-primary mx-2 my-1" @style(['border-radius: 1.25rem', 'background-color: #ff6c0a;' => $categoryId == null, 'border-color: #ff6c0a;' => $categoryId == null])>
                Todas
            </a>

            @foreach ($categories as $category)
                <a href="{{ route('recipes.kanban', ['categoryId' => $category->id]) }}"
                    class="btn btn-sm btn-primary mx-2 my-1" @style(['border-radius: 1.25rem', 'background-color: #ff6c0a;' => $categoryId == $category->id, 'border-color: #ff6c0a;' => $categoryId == $category->id])>
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Recetas --}}
        <div class="row g-3">
            @foreach ($recipes as $recipe)
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card h-100 p-2" style="border: 1px solid #ddd; border-radius: 0.375rem; overflow: hidden;">
                        <div style="aspect-ratio: 16/9;">
                            <iframe src="{{ $recipe->video_url }}" class="card-img-top" style="width: 100%; height: 100%;"
                                title="{{ $recipe->name }}" loading="lazy" allowfullscreen>
                            </iframe>
                        </div>

                        <div class="card-body p-2">
                            <div class="text-center" style="font-size: 1.25rem;">
                                {{ $recipe->name }}
                            </div>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="{{ url('/recipes/detail', ['recipeId' => $recipe->id]) }}"
                                    class="btn btn-outline-secondary px-3 border-0 text-white" style="background: #ff6c0a;">
                                    VER RECETA
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="d-flex justify-content-center my-3">
            {{ $recipes->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
