@extends('layouts.app')

@push('styles')
    <style>
        .pagination .page-link { color: #007bff; }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="border rounded p-4">
            <fieldset class="border rounded p-3">
                <legend class="float-none w-auto px-2 fs-6">Lista de recetas</legend>

                {{-- Buscador --}}
                <form method="GET" action="{{ route('recipes.kanban') }}">
                    <div class="input-group mb-4 px-5">
                        <span class="input-group-text"
                              style="border-right: none; border-radius: 50px 0 0 50px; background-color: #fff;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               style="border-radius: 0; border-left: none;">
                        <button type="submit"
                                class="btn btn-outline-secondary"
                                style="border-radius: 0 50px 50px 0;">
                            Buscar
                        </button>
                    </div>
                </form>

                {{-- Filtro por categorías --}}
                <div class="mb-4 text-center">
                    <a href="{{ route('recipes.kanban') }}"
                       class="btn btn-sm btn-primary"
                       @style([
                           'border-radius: 20px',
                           'padding: 4px 16px',
                           'margin-right: 6px',
                           'background-color: #ff6c0a;' => $categoryId == null,
                           'border-color: #ff6c0a;'     => $categoryId == null,
                       ])>
                        Todas
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('recipes.kanban', ['categoryId' => $category->id]) }}"
                           class="btn btn-sm btn-primary"
                           @style([
                               'border-radius: 20px',
                               'padding: 4px 16px',
                               'margin-right: 6px',
                               'background-color: #ff6c0a;' => $categoryId == $category->id,
                               'border-color: #ff6c0a;'     => $categoryId == $category->id,
                           ])>
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                {{-- Recetas --}}
                <div class="row">
                    @foreach ($recipes as $recipe)
                        <div class="col-12 col-sm-6 col-md-4" style="padding: 0 8px 16px;">
                            <div class="card h-100 p-2"
                                 style="border: 1px solid #ddd; border-radius: 6px; overflow: hidden;">
                                <iframe src="{{ $recipe->video_url }}"
                                        class="card-img-top"
                                        style="height: 150px; width: 100%; object-fit: cover;"
                                        title="{{ $recipe->name }}"
                                        loading="lazy"
                                        allowfullscreen>
                                </iframe>

                                <div class="card-body p-2">
                                    <div class="text-center" style="font-size: 1.5rem;">
                                        {{ $recipe->name }}
                                    </div>
                                    <div class="d-flex justify-content-center mt-3">
                                        <a href="{{ url('/recipes/detail', ['recipeId' => $recipe->id]) }}"
                                           class="btn btn-outline-secondary px-3 border-0 text-white"
                                           style="background: #ff6c0a;">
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

            </fieldset>
        </div>
    </div>
@endsection
