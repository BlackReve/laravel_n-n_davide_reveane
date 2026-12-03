<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArticlesController extends Controller
{
    /**
     * Index: mostra tutti gli articoli del blog.
     */
    public function index(): View
    {
        // with('tags') carica i tag di tutti gli articoli con una sola query (evita il problema N+1)
        $articles = Article::with('tags')->latest()->get();

        return view('articles.index', ['articles' => $articles]);
    }

    /**
     * ByTag: mostra tutti gli articoli collegati a un tag (lato inverso della Many-to-Many).
     */
    public function byTag(Tag $tag): View
    {
        $articles = $tag->articles()->with('tags')->latest()->get();

        return view('articles.by-tag', ['tag' => $tag, 'articles' => $articles]);
    }

    /**
     * Create: mostra il form per inserire un nuovo articolo.
     */
    public function create(): View
    {
        $tags = Tag::orderBy('name')->get();

        return view('articles.create', ['tags' => $tags]);
    }

    /**
     * Store: salva il nuovo articolo nel database e lo collega ai tag scelti.
     */
    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = Article::create([
            'title' => $request->title,
            'studio' => $request->studio,
            'year' => $request->year,
            'body' => $request->body,
            'img' => $request->file('img')->store('images', 'public'),
        ]);

        // attach: aggiunge le righe nella tabella pivot article_tag
        $article->tags()->attach($request->tags);

        return redirect()->route('articles.show', $article)->with('successMessage', 'Hai correttamente inserito il tuo articolo');
    }

    /**
     * Show: mostra il dettaglio di un articolo.
     */
    public function show(Article $article): View
    {
        return view('articles.show', ['article' => $article]);
    }

    /**
     * Edit: mostra il form precompilato con i dati dell'articolo da modificare.
     */
    public function edit(Article $article): View
    {
        $tags = Tag::orderBy('name')->get();

        return view('articles.edit', ['article' => $article, 'tags' => $tags]);
    }

    /**
     * Update: salva nel database le modifiche all'articolo e ai suoi tag.
     */
    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->fill([
            'title' => $request->title,
            'studio' => $request->studio,
            'year' => $request->year,
            'body' => $request->body,
        ]);

        if ($request->hasFile('img')) {
            if ($article->img) {
                Storage::disk('public')->delete($article->img);
            }
            $article->img = $request->file('img')->store('images', 'public');
        }

        $article->save();

        // sync: lascia nella pivot solo i tag selezionati (aggiunge i nuovi e toglie quelli deselezionati)
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('articles.show', $article)->with('successMessage', 'Hai correttamente modificato l\'articolo');
    }

    /**
     * Destroy: elimina l'articolo, la sua locandina e i collegamenti con i tag.
     */
    public function destroy(Article $article): RedirectResponse
    {
        // detach() senza parametri toglie dalla pivot article_tag tutte le righe di questo articolo
        $article->tags()->detach();

        if ($article->img) {
            Storage::disk('public')->delete($article->img);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('successMessage', 'Hai correttamente eliminato l\'articolo');
    }
}
