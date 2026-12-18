<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CatalogImagesSeeder extends Seeder
{
    /**
     * Seed the starting catalog images (authors/covers) into public storage.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('icons');
        Storage::disk('public')->makeDirectory('covers');

        $this->seedAuthorImages();
        $this->seedBookCovers();
    }

    private function seedAuthorImages(): void
    {
        $authors = [
            [
                'first_name' => 'Italo',
                'last_name' => 'Calvino',
                'file' => 'italo-calvino.jpg',
                'description' => 'Scrittore italiano, tra le voci principali del Novecento. Noto per Il barone rampante e Le città invisibili.',
            ],
            [
                'first_name' => 'Elsa',
                'last_name' => 'Morante',
                'file' => 'elsa-morante.jpg',
                'description' => "Scrittrice e poetessa italiana. Autrice di romanzi intensi come La storia e L'isola di Arturo.",
            ],
            [
                'first_name' => 'Primo',
                'last_name' => 'Levi',
                'file' => 'primo-levi.jpg',
                'description' => 'Scrittore e chimico italiano, testimone della Shoah. Autore di Se questo è un uomo.',
            ],
            [
                'first_name' => 'Umberto',
                'last_name' => 'Eco',
                'file' => 'umberto-eco.jpg',
                'description' => 'Semiologo e scrittore italiano. Celebre per Il nome della rosa e Il pendolo di Foucault.',
            ],
            [
                'first_name' => 'Natalia',
                'last_name' => 'Ginzburg',
                'file' => 'natalia-ginzburg.jpg',
                'description' => 'Scrittrice italiana, voce limpida della letteratura del Novecento. Autrice di Lessico famigliare.',
            ],
            [
                'first_name' => 'Leonardo',
                'last_name' => 'Sciascia',
                'file' => 'leonardo-sciascia.jpg',
                'description' => 'Scrittore italiano, maestro del romanzo civile e giallo. Autore di Il giorno della civetta.',
            ],
            [
                'first_name' => 'Carlo',
                'last_name' => 'Fruttero',
                'file' => 'carlo-fruttero.jpg',
                'description' => 'Scrittore e giornalista italiano, celebre per il sodalizio letterario con Franco Lucentini.',
            ],
            [
                'first_name' => 'Franco',
                'last_name' => 'Lucentini',
                'file' => 'franco-lucentini.jpg',
                'description' => 'Scrittore e traduttore italiano, noto per le opere scritte a quattro mani con Carlo Fruttero.',
            ],
            [
                'first_name' => 'Virginia',
                'last_name' => 'Woolf',
                'file' => 'virginia-woolf.jpg',
                'description' => 'Scrittrice britannica, figura centrale del modernismo. Autrice di Gita al faro e Una stanza tutta per sé.',
            ],
        ];

        foreach ($authors as $data) {
            $source = database_path('seeders/images/authors/'.$data['file']);
            if (! is_file($source)) {
                continue;
            }

            $target = 'icons/'.$data['file'];
            Storage::disk('public')->put($target, file_get_contents($source));

            $author = Author::query()
                ->where('first_name', $data['first_name'])
                ->where('last_name', $data['last_name'])
                ->first();

            if (! $author) {
                continue;
            }

            // Do not touch "zio peppe" or any author explicitly excluded.
            if (strtolower(trim($author->first_name.' '.$author->last_name)) === 'zio peppe') {
                continue;
            }

            $author->icon_path = $target;
            if (blank($author->description)) {
                $author->description = $data['description'];
            }
            $author->save();
        }
    }

    private function seedBookCovers(): void
    {
        $covers = [
            'Il barone rampante' => 'il-barone-rampante.jpg',
            'Le città invisibili' => 'le-citta-invisibili.jpg',
            'Marcovaldo' => 'marcovaldo.jpg',
            'La storia' => 'la-storia.jpg',
            "L'isola di Arturo" => 'lisola-di-arturo.jpg',
            'Il sistema periodico' => 'il-sistema-periodico.jpg',
            'Se questo è un uomo' => 'se-questo-e-un-uomo.jpg',
            'Il nome della rosa' => 'il-nome-della-rosa.jpg',
            'Il pendolo di Foucault' => 'il-pendolo-di-foucault.jpg',
            'Lessico famigliare' => 'lessico-famigliare.jpg',
            'Il giorno della civetta' => 'il-giorno-della-civetta.jpg',
            'A ciascuno il suo' => 'a-ciascuno-il-suo.jpg',
            'La donna della domenica' => 'la-donna-della-domenica.jpg',
            'Gita al faro' => 'gita-al-faro.jpg',
            'Una stanza tutta per sé' => 'una-stanza-tutta-per-se.jpg',
        ];

        foreach ($covers as $title => $file) {
            $source = database_path('seeders/images/covers/'.$file);
            if (! is_file($source)) {
                continue;
            }

            $target = 'covers/'.$file;
            Storage::disk('public')->put($target, file_get_contents($source));

            Book::query()
                ->where('title', $title)
                ->update(['cover_path' => $target]);
        }

        $minimalSource = database_path('seeders/images/covers/minimal-book.svg');
        if (! is_file($minimalSource)) {
            return;
        }

        $minimalTarget = 'covers/minimal-book.svg';
        Storage::disk('public')->put($minimalTarget, file_get_contents($minimalSource));

        Book::query()
            ->whereNull('cover_path')
            ->orWhere('cover_path', '')
            ->update(['cover_path' => $minimalTarget]);
    }
}
