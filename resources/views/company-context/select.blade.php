<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Switch Company Context') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600 mb-4">Select the company context for scoped operations and data privacy.</p>

                <div class="space-y-3">
                    @forelse($memberships as $membership)
                        <form method="POST" action="{{ route('company-context.switch') }}" class="flex items-center justify-between rounded border p-4">
                            @csrf
                            <input type="hidden" name="company_id" value="{{ $membership->company_id }}">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $membership->company->name }}</p>
                                <p class="text-xs text-gray-500">Group: {{ $membership->company->group->name }}</p>
                            </div>
                            <x-primary-button type="submit">
                                {{ __('Use this company') }}
                            </x-primary-button>
                        </form>
                    @empty
                        <p class="text-sm text-red-600">No active company memberships found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
