<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// Creato con: php artisan make:controller AuthorController
class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');

        $authors = Author::query()
            ->withCount('books')
            ->when($q, function ($query, string $term): void {
                $like = '%'.mb_strtolower($term).'%';

                $query->where(function ($qq) use ($like): void {
                    $qq->whereRaw('LOWER(first_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(last_name) LIKE ?', [$like]);
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        return view('authors.index', compact('authors', 'q'));
    }

    public function create(): View
    {
        return view('authors.create', ['author' => new Author]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:300'],
            'nationality' => ['nullable', 'string', 'max:40'],
            'birth_year' => ['nullable', 'integer', 'min:0', 'max:'.date('Y')],
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'first_name.required' => 'Il nome è obbligatorio.',
            'last_name.required' => 'Il cognome è obbligatorio.',
            'birth_year.integer' => 'L\'anno di nascita deve essere un numero.',
            'birth_year.max' => 'L\'anno di nascita non è valido.',
            'icon.image' => 'L\'icona deve essere un\'immagine.',
            'icon.mimes' => 'L\'icona deve essere in formato JPG, PNG o WEBP.',
            'icon.max' => 'L\'icona non può superare i 2 MB.',
        ]);

        $author = new Author(collect($data)->except('icon')->all());

        if ($request->hasFile('icon')) {
            $author->icon_path = $request->file('icon')->store('icons', 'public');
        }

        $author->save();

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiunto.');
    }

    public function show(Request $request, Author $author): View
    {
        $q = $request->query('q');

        $booksQuery = $author->books()
            ->with(['authors', 'genre'])
            ->when($q, fn ($query, $term) => $query->where('title', 'like', "%{$term}%"))
            ->orderBy('title');

        $author->setRelation('books', $booksQuery->get());

        return view('authors.show', compact('author', 'q'));
    }

    public function edit(Author $author): View
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:300'],
            'nationality' => ['nullable', 'string', 'max:40'],
            'birth_year' => ['nullable', 'integer', 'min:0', 'max:'.date('Y')],
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'first_name.required' => 'Il nome è obbligatorio.',
            'last_name.required' => 'Il cognome è obbligatorio.',
            'birth_year.integer' => 'L\'anno di nascita deve essere un numero.',
            'birth_year.max' => 'L\'anno di nascita non è valido.',
            'icon.image' => 'L\'icona deve essere un\'immagine.',
            'icon.mimes' => 'L\'icona deve essere in formato JPG, PNG o WEBP.',
            'icon.max' => 'L\'icona non può superare i 2 MB.',
        ]);

        if ($request->hasFile('icon')) {
            if ($author->icon_path) {
                Storage::disk('public')->delete($author->icon_path);
            }
            $author->icon_path = $request->file('icon')->store('icons', 'public');
        }

        $author->fill(collect($data)->except('icon')->all());
        $author->save();

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiornato.');
    }

    public function destroy(Author $author): RedirectResponse
    {
        if ($author->icon_path) {
            Storage::disk('public')->delete($author->icon_path);
        }

        $author->delete();

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autore eliminato.');
    }
}
