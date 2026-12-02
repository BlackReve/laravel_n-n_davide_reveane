 <div class="card mb-3 w-100">
    @if (!$article->img)
        <img src="https://picsum.photos/200/300" class="card-img-top cardImg img-fluid" alt="poster di {{ $title }}">
    @else
         <img src="{{Storage::url($article->img)}}" class="card-img-top cardImg img-fluid" alt="poster di '{{ $title }}'">
    @endif
     <div class="card-body">
         <h5 class="card-title">{{ $article->title }}</h5>
         <h5 class="card-title muted">{{ $article->studio }} - {{ $article->year }}</h5>
         <p class="card-text">{{ Str::limit($article->body, 100) }}</p>
         @if ($article->tags->isNotEmpty())
             <p class="card-text small text-muted">
                 Tag:
                 @foreach ($article->tags as $tag)
                     <a href="{{ route('articles.byTag', $tag) }}">#{{ $tag->name }}</a>
                 @endforeach
             </p>
         @endif
         <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Leggi di più</a>
     </div>
 </div>
