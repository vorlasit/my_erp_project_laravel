<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Product / สร้างสินค้าใหม่') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('inventory.products.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Product Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="code" :value="__('Product Code')" />
                            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" required />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="list_price" :value="__('Price')" />
                            <x-text-input id="list_price" class="block mt-1 w-full" type="number" step="0.01" name="list_price" required />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('inventory.products.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Save Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>