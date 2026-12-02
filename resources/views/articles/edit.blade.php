<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Modifica l'articolo: {{ $article->title }}</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="post" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" name="title" class="form-control" id="title"
                            value="{{ old('title', $article->title) }}">
                    </div>
                    <div class="mb-3">
                        <label for="studio" class="form-label">Studio di animazione:</label>
                        <input type="text" name="studio" class="form-control" id="studio"
                            value="{{ old('studio', $article->studio) }}">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno di uscita:</label>
                        <input type="text" name="year" class="form-control" id="year"
                            value="{{ old('year', $article->year) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Locandina attuale:</label>
                        @if ($article->img)
                            <img src="{{ Storage::url($article->img) }}" alt="locandina di {{ $article->title }}"
                                class="img-thumbnail mb-2" style="max-width: 150px;">
                        @endif
                        <label for="img" class="form-label d-block">Sostituisci la locandina (facoltativo):</label>
                        <input type="file" name="img" class="form-control" id="img">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Tag:</label>
                        @foreach ($tags as $tag)
                            <div class="form-check form-check-inline">
                                {{-- se il form torna indietro con errori uso old(), altrimenti i tag già collegati all'articolo --}}
                                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    id="tag-{{ $tag->id }}"
                                    @checked(in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Recensione</label>
                        <textarea name="body" id="body" cols="30" rows="10" class="form-control">{{ old('body', $article->body) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Salva le modifiche</button>
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-secondary">Annulla</a>
                </form>
            </div>
        </div>
    </div>
</x-layout>
