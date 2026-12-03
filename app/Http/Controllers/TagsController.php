<?php

namespace App\Http\Controllers;

use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagsController extends Controller
{
    /**
     * Create: mostra il form per creare un nuovo tag (e l'elenco di quelli già esistenti).
     */
    public function create(): View
    {
        // withCount('articles') aggiunge il campo articles_count con il numero di articoli collegati
        $tags = Tag::withCount('articles')->orderBy('name')->get();

        return view('tags.create', ['tags' => $tags]);
    }

    /**
     * Store: salva il nuovo tag nel database.
     */
    public function store(TagRequest $request): RedirectResponse
    {
        Tag::create([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.create')->with('successMessage', 'Hai correttamente creato il tag');
    }

    /**
     * Destroy: elimina il tag. Gli articoli restano, perdono solo il collegamento con questo tag.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        // Prima stacco il tag da tutti gli articoli (righe della pivot), poi lo elimino
        $tag->articles()->detach();

        $tag->delete();

        return redirect()->route('tags.create')->with('successMessage', 'Hai correttamente eliminato il tag');
    }
}
