<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Notebook
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('notebooks.store') }}" method="post">
                        @csrf
                        <x-text-input name="name" class="w-full mb-2" placeholder="Notebook name" value="{{ @old('name') }}"></x-text-input>
                        @error('name')
                            <div class="text-sm text-red-500">{{ $message }}</div>
                        @enderror
                        <x-primary-button>Save Notebook</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
