<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="py-2">
                <x-link-button href="{{ route('notebooks.create') }}">
                    + New Notebook
                </x-link-button>
            </div>
            <div class="overflow-hidden ">
                @forelse ($notebooks as $notebook)
                    <div class="p-6 text-gray-900 mb-4 bg-white shadow-sm sm:rounded-lg">
                        <div class="">
                            <h3 class="text-lg font-semibold">
                                <a href="{{ route('notebooks.show', $notebook) }}" class="hover:underline">{{ $notebook->name }}</a>
                            </h3>
                            <span class="text-sm text-gray-500">Last updated: {{ $notebook->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No notebooks available.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
