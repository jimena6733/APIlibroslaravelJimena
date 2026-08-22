<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Buscador de Libros</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container py-5">

        {{-- Título --}}
        <h1 class="text-center text-primary fw-bold mb-4">
            Buscador de Libros
        </h1>

        {{-- Formulario de búsqueda --}}
        <div class="row justify-content-center mb-4">
            <div class="col-md-8">

                <form
                    method="GET"
                    action="{{ route('libros.index') }}"
                >
                    <div class="input-group input-group-lg shadow-sm">

                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Ej.: Programación PHP, Laravel..."
                            value="{{ $buscar ?? '' }}"
                            required
                        >

                        <button
                            type="submit"
                            class="btn btn-primary px-4"
                        >
                            Buscar
                        </button>

                    </div>
                </form>

            </div>
        </div>

        {{-- Resultados encontrados --}}
        @if(isset($libros['items']) && count($libros['items']) > 0)

            <div class="row row-cols-1 row-cols-md-3 g-4">

                @foreach($libros['items'] as $libro)

                    @php
                        $info = $libro['volumeInfo'] ?? [];

                        $portada = $info['imageLinks']['thumbnail']
                            ?? 'https://placehold.co/128x192?text=Sin+Portada';
                    @endphp

                    <div class="col">

                        <div class="card h-100 shadow-sm border-0">

                            {{-- Portada --}}
                            <div class="text-center pt-3 bg-white">

                                <img
                                    src="{{ $portada }}"
                                    class="card-img-top img-fluid"
                                    style="height: 200px; object-fit: contain;"
                                    alt="Portada de {{ $info['title'] ?? 'libro sin título' }}"
                                >

                            </div>

                            {{-- Información --}}
                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title">
                                    {{ $info['title'] ?? 'Sin título' }}
                                </h5>

                                <p class="card-text text-muted small mb-1">
                                    <strong>Autor:</strong>

                                    {{ isset($info['authors'])
                                        ? implode(', ', $info['authors'])
                                        : 'Desconocido' }}
                                </p>

                                <p class="card-text text-muted small mb-3">
                                    <strong>Editorial:</strong>

                                    {{ $info['publisher'] ?? 'No disponible' }}
                                </p>

                                @if(isset($info['infoLink']))

                                    <a
                                        href="{{ $info['infoLink'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-outline-primary btn-sm mt-auto"
                                    >
                                        Ver en Google Books
                                    </a>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        {{-- No se encontraron resultados --}}
        @elseif($buscar)

            <div
                class="alert alert-warning text-center"
                role="alert"
            >
                No se encontraron libros que coincidan con la búsqueda.
            </div>

        @endif

    </div>

</body>
</html>
