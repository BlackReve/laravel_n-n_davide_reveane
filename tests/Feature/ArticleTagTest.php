<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleTagTest extends TestCase
{
    use RefreshDatabase;

    public function test_si_puo_creare_un_tag(): void
    {
        $this->get(route('tags.create'))->assertOk();

        $this->post(route('tags.store'), ['name' => 'Shonen'])->assertRedirect(route('tags.create'));

        $this->assertDatabaseHas('tags', ['name' => 'Shonen']);
    }

    public function test_un_tag_duplicato_non_viene_salvato(): void
    {
        Tag::create(['name' => 'Isekai']);

        $this->post(route('tags.store'), ['name' => 'Isekai'])->assertSessionHasErrors('name');
    }

    public function test_si_puo_creare_un_articolo_con_i_tag(): void
    {
        Storage::fake('public');
        $tags = collect(['Mecha', 'Seinen'])->map(fn ($name) => Tag::create(['name' => $name]));

        $this->get(route('articles.create'))->assertOk()->assertSee('Mecha');

        $response = $this->post(route('articles.store'), [
            'title' => 'Evangelion',
            'studio' => 'Gainax',
            'year' => '1995',
            'body' => 'Un classico dei robot giganti',
            'img' => UploadedFile::fake()->createWithContent('eva.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')),
            'tags' => $tags->pluck('id')->all(),
        ]);

        $article = Article::first();
        $response->assertRedirect(route('articles.show', $article));
        $this->assertCount(2, $article->tags);
        Storage::disk('public')->assertExists($article->img);

        $this->get(route('articles.show', $article))->assertSee('#Mecha')->assertSee('#Seinen');
        $this->get(route('articles.index'))->assertSee('Evangelion');
    }

    public function test_la_modifica_sincronizza_i_tag(): void
    {
        $article = Article::factory()->create();
        [$shonen, $fantasy] = collect(['Shonen', 'Fantasy'])->map(fn ($name) => Tag::create(['name' => $name]))->all();
        $article->tags()->attach($shonen);

        $this->get(route('articles.edit', $article))->assertOk();

        $this->put(route('articles.update', $article), [
            'title' => 'Titolo modificato',
            'studio' => 'Bones',
            'year' => '2009',
            'body' => 'Recensione modificata',
            'tags' => [$fantasy->id],
        ])->assertRedirect(route('articles.show', $article));

        $article->refresh();
        $this->assertSame('Titolo modificato', $article->title);
        $this->assertSame([$fantasy->id], $article->tags->pluck('id')->all());

        // lato inverso della Many-to-Many
        $this->get(route('articles.byTag', $fantasy))->assertSee('Titolo modificato');
    }

    public function test_si_puo_eliminare_un_articolo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/locandina.jpg', 'contenuto');
        $article = Article::factory()->create(['img' => 'images/locandina.jpg']);
        $tag = Tag::create(['name' => 'Mecha']);
        $article->tags()->attach($tag);

        $this->get(route('articles.show', $article))->assertSee('Elimina');

        $this->delete(route('articles.destroy', $article))->assertRedirect(route('articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertDatabaseMissing('article_tag', ['article_id' => $article->id]);
        Storage::disk('public')->assertMissing('images/locandina.jpg');
        // il tag resta, perde solo il collegamento
        $this->assertDatabaseHas('tags', ['id' => $tag->id]);
    }

    public function test_si_puo_eliminare_un_tag(): void
    {
        $article = Article::factory()->create();
        $tag = Tag::create(['name' => 'Isekai']);
        $article->tags()->attach($tag);

        $this->get(route('tags.create'))->assertSee('Elimina');

        $this->delete(route('tags.destroy', $tag))->assertRedirect(route('tags.create'));

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
        $this->assertDatabaseMissing('article_tag', ['tag_id' => $tag->id]);
        // l'articolo resta, perde solo il tag
        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }
}
