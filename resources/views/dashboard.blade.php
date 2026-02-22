<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Operations Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="font-semibold">Current Company Context</p>
                    <p>{{ auth()->user()->currentCompany?->name ?? 'Not selected' }}</p>
                    <p class="text-sm text-gray-500">Group: {{ auth()->user()->currentGroup?->name ?? 'Not selected' }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-sm text-gray-700">
                    Module 1 delivered: auth, company switching, role/permission scaffolding, and tenancy context enforcement.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
