<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Scrivi un articolo sul tuo anime preferito:</h2>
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
                <form method="post" action="{{ route('articles.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" name="title" class="form-control" id="title" value="{{ old('title') }}">
                    </div>
                    <div class="mb-3">
                        <label for="studio" class="form-label">Studio di animazione:</label>
                        <input type="text" name="studio" class="form-control" id="studio" value="{{ old('studio') }}">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno di uscita:</label>
                        <input type="text" name="year" class="form-control" id="year" value="{{ old('year') }}">
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Inserisci una locandina:</label>
                        <input type="file" name="img" class="form-control" id="img">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Tag:</label>
                        @forelse ($tags as $tag)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    id="tag-{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted">Non ci sono ancora tag. <a href="{{ route('tags.create') }}">Creane uno</a></p>
                        @endforelse
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Recensione</label>
                        <textarea name="body" id="body" cols="30" rows="10" class="form-control">{{ old('body') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Inserisci il tuo articolo</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
