<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ request()->routeIs('notes.index') ? 'Notes' : 'Trash' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="py-2">
                <x-alert-success>{{ session('success') }}</x-alert-success>
                @if(request()->routeIs('notes.index'))
                <x-link-button href="{{ route('notes.create') }}">
                    + New Note
                </x-link-button>
                @endif
            </div>
            <div class="overflow-hidden ">
                @forelse ($notes as $note)
                    <div class="p-6 text-gray-900 mb-4 bg-white shadow-sm sm:rounded-lg">
                        <div class="">
                            <h3 class="text-lg font-semibold">
                                <a 
                                @if(request()->routeIs('notes.index'))
                                    href="{{ route('notes.show', $note) }}" 
                                @else
                                    href="{{ route('trashed.show', $note) }}"
                                @endif
                                class="hover:underline">{{ $note->title }}</a>
                            </h3>
                            <p class="text-gray-600">{{ Str::limit($note->text, 200, '...') }}</p>
                            <span class="text-sm text-gray-500">Last updated: {{ $note->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No notes available.</p>
                @endforelse
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
