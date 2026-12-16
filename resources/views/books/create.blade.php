<x-layout title="Nuovo libro">
    <form method="POST" action="{{ route('books.store') }}" class="stack" enctype="multipart/form-data">
        @csrf
        @include('books._form')
        <button type="submit">Salva</button>
    </form>
</x-layout>
