<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Note
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('notes.update', $note) }}" method="post">
                        @method('put')
                        @csrf
                        <x-text-input name="title" class="w-full" placeholder="Note title" value="{{ @old('title', $note->title) }}"></x-text-input>
                        @error('title')
                            <div class="text-sm text-red-500">{{ $message }}</div>
                        @enderror
                        <x-textarea name="text" class="w-full mt-2" placeholder="Note text" rows="8" value="{{ @old('text', $note->text) }}"></x-textarea>
                        @error('text')
                            <div class="text-sm text-red-500">{{ $message }}</div>
                        @enderror
                        <select name="notebook_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mb-2">
                            <option value="">-- Select notebook --</option>
                            @foreach($notebooks as $notebook)
                                <option value="{{ $notebook->id }}"
                                    @if($notebook->id === $note->note_book_id)
                                        selected
                                    @endif
                                >{{ $notebook->name }}</option>
                            @endforeach
                        </select>
                        <x-primary-button>Save Note</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
