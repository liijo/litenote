<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ !$note->trashed() ? 'Notes' : 'Trash' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-alert-success>{{ session('success') }}</x-alert-success>
            <div class="overflow-hidden ">
                <div class="p-6 text-gray-900 mb-4 bg-white shadow-sm sm:rounded-lg">
                    <div class="">
                        <h3 class="text-lg font-semibold">
                            {{ $note->title }}
                        </h3>
                        <p class="text-gray-600 whitespace-pre-wrap">{{ $note->text }}</p>
                        <div class="flex justify-between items-center">
                            @if(!$note->trashed())
                                <span class="text-sm text-gray-500">Created on: {{ $note->created_at->diffForHumans() }}</span>
                                <span class="text-sm text-gray-500">Last updated: {{ $note->updated_at->diffForHumans() }}</span>
                                <div class="flex">
                                    <x-link-button class="ml-auto" href="{{ route('notes.edit', $note) }}">Edit Note</x-link-button>
                                    <form action="{{ route('notes.destroy', $note) }}" method="post">
                                        @method('delete')        
                                        @csrf
                                        <x-primary-button class="bg-red-600" onclick="return confirm('Are you sure to trash?')">Trash Note</x-primary-button>
                                    </form>
                                </div>
                            @else
                                <span class="text-sm text-gray-500">Trashed: {{ $note->deleted_at->diffForHumans() }}</span>
                                <div class="flex">
                                    <form action="{{ route('trashed.update', $note) }}" method="post">
                                        @method('put')        
                                        @csrf
                                        <x-primary-button class="" onclick="return confirm('Are you sure?')">Restore Note</x-primary-button>
                                    </form>
                                    <form action="{{ route('trashed.destroy', $note) }}" method="post">
                                        @method('delete')        
                                        @csrf
                                        <x-primary-button class="bg-red-600" onclick="return confirm('Are you sure to delete?')">Delete Note</x-primary-button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
