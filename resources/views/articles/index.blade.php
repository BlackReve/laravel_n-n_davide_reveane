<x-layout>

    <header>
        <div class="container-fluid articles">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-4 text-danger fw-bold text-center">Tutti i nostri Articoli</h2>
                </div>
                @if (session()->has('successMessage'))
                    <div class="col-12 col-md-8">
                        <div class="alert alert-success">{{ session('successMessage') }}</div>
                    </div>
                @endif
                <div class="text-center mb-4">
                    <a href="{{ route('articles.create') }}" class="btn btn-light">Aggiungi un articolo</a>
                </div>
                @forelse ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-3 d-flex">
                        <x-card :article="$article" title="{{ $article->title }}" />
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="lead">Non ci sono ancora articoli. Inserisci il primo!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </header>

</x-layout>
