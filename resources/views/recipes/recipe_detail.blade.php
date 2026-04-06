{{-- resources/views/recipes/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-3">

    <div class="row">
        <div class="col-2">
            {{-- ── Botón Volver a recetas ── --}}
            <div class="mb-3">
                <a href="{{ url('/recipes/kanban') }}"
                class="btn btn-outline-secondary px-4 border-0 text-white" style="font-size:0.75rem; background: #ff6c0a;">
                    &larr; VOLVER
                </a>
            </div>
        </div>
        <div class="col-8">
            {{-- ── Hero: imagen de fondo con título superpuesto ── --}}
            {{--
                Bootstrap 5 no tiene una clase nativa para "background-image + overlay",
                pero podemos combinar ratio + card-img-overlay que SÍ son utilidades de Bootstrap.
            --}}
            <div class="card border-0 rounded overflow-hidden mb-4 text-white"
                style="min-height:250px;
                        background: url('{{ $recipe->image_url ?? 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80' }}')
                                    center/cover no-repeat;">
                {{-- Capa oscura usando card-img-overlay de Bootstrap --}}
                <div class="card-img-overlay d-flex flex-column justify-content-end text-center
                            p-3 rounded"
                    style="background:linear-gradient(to top,rgba(0,0,0,.65) 0%,rgba(0,0,0,.05) 55%)">
                    <h1 class="card-title fw-bold text-uppercase mb-0 fs-2 lh-1 text-white">
                        {{ $recipe->name ?? 'DONUTS' }}
                    </h1>
                </div>
            </div>
        </div>
    </div>
    

    

    {{-- ── Fila: Preparación (izquierda) + Sidebar (derecha) ── --}}
    <div class="row g-3 mb-4 mt-3">

        {{-- Preparación --}}
        <div class="col-12 col-md-8">
            <div class="card h-100 rounded-1 border">
                <div class="card-header bg-white border-bottom text-center
                            text-uppercase fw-bold small py-2 tracking-wide" style="font-size:1.50rem;">
                    Preparación
                </div>
                <div class="card-body">
                    <p class="text-secondary mb-0" style="font-size:1rem;line-height:1.75">
                        {!! nl2br(e($recipe->preparation ??
                            'Lavar el arroz y ponerlo a remojar en agua fría durante 30 minutos. Escurrir y colocar en una olla con agua fría. Llevar a ebullición y cocinar a fuego medio hasta que el arroz esté suave. Agregar la leche, el azúcar, la canela y la ralladura de limón. Remover constantemente a fuego bajo hasta obtener una consistencia cremosa. Añadir la leche condensada y continuar removiendo por 10 minutos más. Retirar del fuego, distribuir en recipientes y espolvorear con canela molida. Refrigerar al menos 2 horas antes de servir.'
                        )) !!}
                    </p>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-12 col-md-4 d-flex flex-column gap-3">

            {{-- Categoría --}}
            <div class="card rounded-1 border mb-4">
                <div class="card-header bg-white border-bottom text-center
                            text-uppercase fw-bold small py-2" style="font-size:1.5rem;">
                    Categoría
                </div>
                <div class="card-body py-2 text-center" style="font-size:1.5rem;">
                    <span class="fw-medium">{{ $recipe->category ?? 'Postres' }}</span>
                </div>
            </div>

            {{-- Calificar receta ── estrellas con btn-check de Bootstrap (sin radio visibles) --}}
            <div class="card rounded-1 border">
                <div class="card-header bg-white border-bottom text-center
                            text-uppercase fw-bold small py-2" style="font-size:1.5rem;">
                    Calificar Receta
                </div>
                <div class="card-body py-3">
                    <form action="#"
                          method="POST">
                        @csrf
                        {{--
                            btn-check oculta el <input radio> y convierte el <label>
                            en un botón toggle. btn-outline-warning activo = fondo amarillo.
                            No se necesita JS ni CSS extra.
                        --}}
                        <div class="d-flex justify-content-center gap-2 mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio"
                                       class="btn-check"
                                       name="rating"
                                       id="star{{ $i }}"
                                       value="{{ $i }}"
                                       autocomplete="off"
                                       {{ (isset($recipe) && $recipe->user_rating == $i) ? 'checked' : '' }}
                                       style="display: none;">
                                <label class="btn btn-outline-warning lh-1 px-2 py-1 fs-4"
                                       for="star{{ $i }}" style="border: none; font-size:2rem;">
                                    &#9733;
                                </label>
                            @endfor
                        </div>
                        <div class="d-grid text-center">
                            <button type="submit" class="btn btn-outline-secondary px-3 border-0 text-white" style="background: #ff6c0a;">
                                Enviar calificación
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Recetas relacionadas ── Bootstrap Carousel nativo ── --}}
    <div class="card rounded-1 border">
        <div class="card-header bg-white border-bottom text-center
                    text-uppercase fw-bold small py-2" style="font-size:1.5rem;">
            Recetas Relacionadas
        </div>

        <div class="card-body px-5 py-3 position-relative">

            @php
                $related = $relatedRecipes ?? collect([
                    ['name' => 'DONUTS', 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80', 'slug' => '#'],
                    ['name' => 'DONUTS', 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80', 'slug' => '#'],
                    ['name' => 'DONUTS', 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80', 'slug' => '#'],
                    ['name' => 'DONUTS', 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500&q=80', 'slug' => '#'],
                    ['name' => 'Mariscos fritos', 'image' => 'https://images.unsplash.com/photo-1543353071-087092ec393a?auto=format&fit=crop&w=1350&q=80', 'slug' => '#'],
                    ['name' => 'Mariscos fritos', 'image' => 'https://images.unsplash.com/photo-1543353071-087092ec393a?auto=format&fit=crop&w=1350&q=80', 'slug' => '#'],
                    ['name' => 'Mariscos fritos', 'image' => 'https://images.unsplash.com/photo-1543353071-087092ec393a?auto=format&fit=crop&w=1350&q=80', 'slug' => '#'],
                    ['name' => 'Mariscos fritos', 'image' => 'https://images.unsplash.com/photo-1543353071-087092ec393a?auto=format&fit=crop&w=1350&q=80', 'slug' => '#'],
                ]);
                $chunks = $related->chunk(4);
            @endphp

            <div id="relatedCarousel" class="carousel slide" data-bs-ride="false">

                <div class="carousel-inner">
                    @foreach ($chunks as $idx => $chunk)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
                                @foreach ($chunk as $rel)
                                    @php
                                        $relName  = is_array($rel) ? $rel['name']  : $rel->name;
                                        $relImage = is_array($rel) ? $rel['image'] : $rel->image_url;
                                        $relSlug  = is_array($rel) ? $rel['slug']  : route('recipes.show', $rel->slug);
                                    @endphp
                                    <div class="col">
                                        <a href="{{ $relSlug }}"
                                           class="d-block text-decoration-none text-dark text-center">
                                            <img src="{{ $relImage }}"
                                                 alt="{{ $relName }}"
                                                 class="img-fluid rounded border w-100 object-fit-cover"
                                                 style="aspect-ratio:1/1"
                                                 loading="lazy">
                                            <p class="mt-2 mb-0 fw-semibold text-uppercase"
                                               style="font-size:1rem;letter-spacing:.05em">
                                                {{ $relName }}
                                            </p>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Flecha anterior: posicionada a la izquierda del carousel --}}
                <button class="carousel-control-prev"
                        type="button"
                        data-bs-target="#relatedCarousel"
                        data-bs-slide="prev"
                        style="width:2.25rem;border:none;">
                    <span class="carousel-control-prev-icon bg-secondary rounded-circle p-3 opacity-75"
                          aria-hidden="true"></span>
                </button>

                {{-- Flecha siguiente --}}
                <button class="carousel-control-next"
                        type="button"
                        data-bs-target="#relatedCarousel"
                        data-bs-slide="next"
                        style="width:2.25rem;border:none;">
                    <span class="carousel-control-next-icon bg-secondary rounded-circle p-3 opacity-75"
                          aria-hidden="true"></span>
                </button>

            </div>
        </div>
    </div> 

</div>
@endsection