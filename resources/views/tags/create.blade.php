<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Crea un nuovo tag:</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                @if (session()->has('successMessage'))
                    <div class="alert alert-success">{{ session('successMessage') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="post" action="{{ route('tags.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome del tag:</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Crea il tag</button>
                </form>

                <h4 class="mt-5">Tag esistenti:</h4>
                <ul class="list-group">
                    @forelse ($tags as $tag)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <a href="{{ route('articles.byTag', $tag) }}">#{{ $tag->name }}</a>
                                ({{ $tag->articles_count }} articoli)
                            </span>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                onsubmit="return confirm('Sei sicuro di voler eliminare il tag #{{ $tag->name }}? Gli articoli non verranno eliminati.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Elimina</button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item">Non ci sono ancora tag.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-layout>
