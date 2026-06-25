<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Manage User Roles') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @include('partials.flash')

                <div class="mb-6">
                    <p class="text-sm text-gray-500">User</p>
                    <p class="text-base font-medium text-gray-900">{{ $user->name }} <span class="text-gray-400">({{ $user->email }})</span></p>
                </div>

                <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label :value="__('Roles')" />
                        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @forelse ($roles as $role)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        @checked(in_array($role->name, old('roles', $userRoles)))>
                                    <span class="ms-2 text-sm text-gray-700">{{ $role->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-400">No roles available. Create some first.</p>
                            @endforelse
                        </div>
                        <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Roles') }}</x-primary-button>
                        <a href="{{ route('users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
