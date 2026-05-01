@extends('layouts.app')

@section('content')
    <div class="container-fluid container-md px-3 px-md-4 pt-5 mt-3">

        {{-- Encabezado: título + video --}}
        <div class="row">
            <div class="col-12">
                <h3 class="card-title text-uppercase text-break text-center mt-1 mt-md-3 mb-3 mb-md-4">
                    {{ $recipe->name ?? 'Receta sin título' }}
                </h3>
                <div class="card border-0 rounded overflow-hidden mb-4">
                    <div style="aspect-ratio: 16/9;">
                        <iframe src="{{ $recipe->video_url }}" style="width: 100%; height: 100%;" title="{{ $recipe->name }}"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preparación (izquierda) + Sidebar (derecha) --}}
        <div class="row mb-4 mt-3">

            {{-- Preparación --}}
            <div class="col-12 col-md-8">
                <div class="card h-100 rounded-1 border">
                    <div class="card-header bg-white border-bottom text-center fw-bold small py-2" style="font-size: 1rem;">
                        PREPARACIÓN
                    </div>
                    <div class="card-body p-2">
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
            <div class="col-12 col-md-4 d-flex flex-column">

                {{-- Categoría --}}
                <div class="card rounded-1 border mb-3">
                    <div class="card-header bg-white border-bottom text-center text-uppercase fw-bold small py-2"
                        style="font-size: 1rem;">
                        Categoría
                    </div>
                    <div class="card-body py-2 text-center" style="font-size: 1rem;">
                        <span class="fw-medium">{{ $recipe->category->name ?? 'Sin categoría' }}</span>
                    </div>
                </div>

                {{-- Calificar receta --}}
                <form action="{{ route('recipes.rate', ['recipeId' => $recipe->id]) }}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-center mb-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <input type="radio" class="btn-check d-none" name="rating" id="star{{ $i }}"
                                value="{{ $i }}" autocomplete="off" {{ $recipe->rating == $i ? 'checked' : '' }}>
                            <label class="btn btn-outline-warning lh-1 px-2 py-1" for="star{{ $i }}"
                                style="border: none; font-size: 1.5rem;">
                                &#9733;
                            </label>
                        @endfor
                    </div>
                    <div class="d-grid text-center">
                        <button type="submit" class="btn btn-outline-secondary px-3 border-0 text-white"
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
                style="font-size: 1rem;">
                Recetas Relacionadas
            </div>

            <div class="card-body px-2 px-md-5 py-3 position-relative">
                @php $chunks = $relatedRecipes->chunk($is_mobile ? 2 : 4); @endphp

                <div id="relatedCarousel" class="carousel slide" data-ride="carousel">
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
                                                    <iframe src="{{ $rel->video_url }}" title="{{ $rel->name }}"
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

                    <a class="carousel-control-prev" href="#relatedCarousel" role="button" data-slide="prev"
                        style="width: 2.25rem;">
                        <span class="carousel-control-prev-icon bg-secondary rounded-circle p-3 opacity-75"
                            aria-hidden="true"></span>
                    </a>

                    <a class="carousel-control-next" href="#relatedCarousel" role="button" data-slide="next"
                        style="width: 2.25rem;">
                        <span class="carousel-control-next-icon bg-secondary rounded-circle p-3 opacity-75"
                            aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-check').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('label.btn-outline-warning').forEach(function(label) {
                    label.style.backgroundColor = '';
                    label.style.color = '';
                });
                document.querySelector('label[for="' + this.id + '"]').style.backgroundColor = '#ffc107';
                document.querySelector('label[for="' + this.id + '"]').style.color = '#212529';
            });
        });
    </script>
@endpush
