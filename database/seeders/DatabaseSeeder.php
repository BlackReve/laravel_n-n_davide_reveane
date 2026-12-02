<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tags = collect(['Shonen', 'Seinen', 'Isekai', 'Mecha', 'Fantasy', 'Azione', 'Slice of Life', 'Commedia'])
            ->mapWithKeys(fn ($name) => [$name => Tag::create(['name' => $name])]);

        $articles = [
            [
                'title' => 'Fullmetal Alchemist: Brotherhood',
                'img' => 'fullmetal-alchemist.jpg',
                'studio' => 'Bones',
                'year' => '2009',
                'body' => 'Due fratelli, un errore imperdonabile e un viaggio per rimediare. Una storia che parla di sacrificio, di scelte e di cosa significhi davvero essere umani. Ancora oggi uno dei punti di riferimento del genere.',
                'tags' => ['Shonen', 'Fantasy', 'Azione'],
            ],
            [
                'title' => 'Neon Genesis Evangelion',
                'img' => 'evangelion.jpg',
                'studio' => 'Gainax',
                'year' => '1995',
                'body' => 'Sembra il solito anime di robot giganti, ma bastano pochi episodi per capire che i veri mostri sono dentro i personaggi. Un classico che ha cambiato il modo di raccontare i mecha.',
                'tags' => ['Mecha', 'Seinen'],
            ],
            [
                'title' => 'Frieren - Oltre la fine del viaggio',
                'img' => 'frieren.jpg',
                'studio' => 'Madhouse',
                'year' => '2023',
                'body' => 'Cosa succede dopo che gli eroi hanno sconfitto il Re dei Demoni? Un fantasy lento e malinconico sul tempo che passa e sui legami che ci restano dentro.',
                'tags' => ['Fantasy', 'Slice of Life'],
            ],
            [
                'title' => 'Konosuba',
                'img' => 'konosuba.jpg',
                'studio' => 'Studio Deen',
                'year' => '2016',
                'body' => 'Un isekai che prende in giro tutti gli isekai: un protagonista sfortunato, una dea inutile e un gruppo di avventurieri disastrosi. Si ride dall\'inizio alla fine.',
                'tags' => ['Isekai', 'Commedia', 'Fantasy'],
            ],
        ];

        // Svuoto la cartella delle locandine così ogni migrate:fresh --seed riparte pulito
        Storage::disk('public')->deleteDirectory('images');

        foreach ($articles as $data) {
            // Le locandine originali stanno in database/seeders/images:
            // le copio nello storage pubblico (storage/app/public/images) come farebbe il form
            $path = database_path('seeders/images/'.$data['img']);
            $data['img'] = file_exists($path) ? Storage::disk('public')->putFile('images', new File($path)) : null;

            $article = Article::create(collect($data)->except('tags')->all());
            $article->tags()->attach($tags->only($data['tags'])->pluck('id'));
        }
    }
}
