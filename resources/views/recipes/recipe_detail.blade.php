@extends('layouts.app')

@section('content')
    <div class="container" style="padding-top: 60px;">

        {{-- Encabezado: botón volver + título + video --}}
        <div class="row">
            <div class="col-2">
                <div class="mb-3">
                    <a href="{{ url('/recipes/kanban') }}"
                       class="btn btn-outline-secondary px-4 border-0 text-white"
                       style="font-size: 0.75rem; background: #ff6c0a;">
                        &larr; VOLVER
                    </a>
                </div>
            </div>

            <div class="col-8">
                <h3 class="card-title text-uppercase text-break text-center">
                    {{ $recipe->name ?? 'Receta sin título' }}
                </h3>
                <div class="card border-0 rounded overflow-hidden mb-4" style="min-height: 250px;">
                    <iframe src="{{ $recipe->video_url }}"
                            class="card-img-top"
                            style="height: 300px; width: 100%; object-fit: cover;"
                            title="{{ $recipe->name }}"
                            loading="lazy"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>

        {{-- Preparación (izquierda) + Sidebar (derecha) --}}
        <div class="row g-3 mb-4 mt-3">

            {{-- Preparación --}}
            <div class="col-12 col-md-8">
                <div class="card h-100 rounded-1 border">
                    <div class="card-header bg-white border-bottom text-center fw-bold small py-2"
                         style="font-size: 1.5rem;">
                        PREPARACIÓN
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-0" style="font-size: 1rem; line-height: 1.75;">
                            INGREDIENTES:<br>
                            {!! nl2br(e($recipe->ingredients ?? 'Sin Ingredientes')) !!}
                            <br><br>
                            PROCEDIMIENTO:<br>
                            {!! nl2br(e($recipe->procedure ?? 'Sin Procedimiento')) !!}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-12 col-md-4 d-flex flex-column gap-3">

                {{-- Categoría --}}
                <div class="card rounded-1 border mb-4">
                    <div class="card-header bg-white border-bottom text-center text-uppercase fw-bold small py-2"
                         style="font-size: 1.5rem;">
                        Categoría
                    </div>
                    <div class="card-body py-2 text-center" style="font-size: 1.5rem;">
                        <span class="fw-medium">{{ $recipe->category->name ?? 'Sin categoría' }}</span>
                    </div>
                </div>

                {{-- Calificar receta --}}
                <form action="{{ route('recipes.rate', ['recipeId' => $recipe->id]) }}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-center gap-2 mb-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <input type="radio"
                                   class="btn-check d-none"
                                   name="rating"
                                   id="star{{ $i }}"
                                   value="{{ $i }}"
                                   autocomplete="off"
                                   {{ $recipe->rating == $i ? 'checked' : '' }}>
                            <label class="btn btn-outline-warning lh-1 px-2 py-1"
                                   for="star{{ $i }}"
                                   style="border: none; font-size: 2rem;">
                                &#9733;
                            </label>
                        @endfor
                    </div>
                    <div class="d-grid text-center">
                        <button type="submit"
                                class="btn btn-outline-secondary px-3 border-0 text-white"
                                style="background: #ff6c0a;">
                            Enviar calificación
                        </button>
                    </div>
                </form>

            </div>
        </div>

        {{-- Recetas relacionadas --}}
        <div class="card rounded-1 border">
            <div class="card-header bg-white border-bottom text-center text-uppercase fw-bold small py-2"
                 style="font-size: 1.5rem;">
                Recetas Relacionadas
            </div>

            <div class="card-body px-5 py-3 position-relative">
                @php $chunks = $relatedRecipes->chunk(4); @endphp

                <div id="relatedCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach ($chunks as $idx => $chunk)
                            <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
                                    @foreach ($chunk as $rel)
                                        <div class="col">
                                            <a href="{{ url('/recipes/detail', ['recipeId' => $rel->id]) }}"
                                               class="d-block text-decoration-none text-dark text-center">
                                                <div class="rounded border overflow-hidden w-100"
                                                     style="aspect-ratio: 16/9; position: relative;">
                                                    <iframe src="{{ $rel->video_url }}"
                                                            title="{{ $rel->name }}"
                                                            loading="lazy"
                                                            allowfullscreen
                                                            style="width: 100%; height: 100%; border: none; object-fit: cover;">
                                                    </iframe>
                                                </div>
                                                <p class="mt-2 mb-0 fw-semibold text-uppercase"
                                                   style="font-size: 1rem; letter-spacing: .05em;">
                                                    {{ $rel->name }}
                                                </p>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev"
                            type="button"
                            data-bs-target="#relatedCarousel"
                            data-bs-slide="prev"
                            style="width: 2.25rem; border: none;">
                        <span class="carousel-control-prev-icon bg-secondary rounded-circle p-3 opacity-75"
                              aria-hidden="true"></span>
                    </button>

                    <button class="carousel-control-next"
                            type="button"
                            data-bs-target="#relatedCarousel"
                            data-bs-slide="next"
                            style="width: 2.25rem; border: none;">
                        <span class="carousel-control-next-icon bg-secondary rounded-circle p-3 opacity-75"
                              aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-check').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.querySelectorAll('label.btn-outline-warning').forEach(function (label) {
                    label.style.backgroundColor = '';
                    label.style.color = '';
                });
                document.querySelector('label[for="' + this.id + '"]').style.backgroundColor = '#ffc107';
                document.querySelector('label[for="' + this.id + '"]').style.color = '#212529';
            });
        });
    </script>
@endpush
