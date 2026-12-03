<x-layout>

    <div class="container my-5">
        @if (session()->has('successMessage'))
            <div class="alert alert-success">{{ session('successMessage') }}</div>
        @endif
        <div class="row">
            <h2 class="display-5 text-center mb-4">Dettaglio dell'articolo: {{ $article->title }}</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-4 d-flex justify-content-center mb-3">
                @if ($article->img)
                    <img src="{{ Storage::url($article->img) }}" class="img-fluid" alt="locandina di {{ $article->title }}">
                @else
                    <img src="https://picsum.photos/300/450" class="img-fluid" alt="locandina di {{ $article->title }}">
                @endif
            </div>
            <div class="col-12 col-md-6">
                <h3>Titolo: {{ $article->title }}</h3>
                <h4>Studio: {{ $article->studio }}</h4>
                <p class="text-muted">Anno di uscita: {{ $article->year }}</p>
                <p class="text-muted">
                    Tag:
                    @forelse ($article->tags as $tag)
                        <a href="{{ route('articles.byTag', $tag) }}">#{{ $tag->name }}</a>
                    @empty
                        nessun tag
                    @endforelse
                </p>
                <p>{{ $article->body }}</p>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Torna agli articoli</a>
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifica</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST"
                        onsubmit="return confirm('Sei sicuro di voler eliminare questo articolo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout>
