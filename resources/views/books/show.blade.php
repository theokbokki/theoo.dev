<x-layout base-class="books">
    <header class="books__header">
        <x-nav/>
        <a href="{{ route('books.index') }}" class="books__back">← Back</a>
        <h1 class="books__title">{{ $book->title }}</h1>
        <p class="books__intro">{{ $book->author }}</p>
    </header>
    <main class="books__content">
        {!! str($book->content)->markdown()->sanitizeHtml() !!}
    </main>
</x-layout>
