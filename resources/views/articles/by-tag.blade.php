<x-layout>

    <header>
        <div class="container-fluid articles">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-4 text-danger fw-bold text-center">Articoli con il tag #{{ $tag->name }}</h2>
                </div>
                @forelse ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-3 d-flex">
                        <x-card :article="$article" title="{{ $article->title }}" />
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="lead">Nessun articolo ha ancora il tag #{{ $tag->name }}.</p>
                    </div>
                @endforelse
                <div class="text-center my-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-light">Torna a tutti gli articoli</a>
                </div>
            </div>
        </div>
    </header>

</x-layout>
