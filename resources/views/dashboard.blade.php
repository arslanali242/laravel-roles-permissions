<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                @can('view roles')
                    <a href="{{ route('roles.index') }}" class="block bg-white p-6 shadow-sm sm:rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-gray-800">Roles</h3>
                        <p class="text-sm text-gray-500 mt-1">Create roles and assign permissions.</p>
                    </a>
                @endcan
                @can('view permissions')
                    <a href="{{ route('permissions.index') }}" class="block bg-white p-6 shadow-sm sm:rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-gray-800">Permissions</h3>
                        <p class="text-sm text-gray-500 mt-1">Define what actions are allowed.</p>
                    </a>
                @endcan
                @can('view users')
                    <a href="{{ route('users.index') }}" class="block bg-white p-6 shadow-sm sm:rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-gray-800">Users</h3>
                        <p class="text-sm text-gray-500 mt-1">Assign roles to users.</p>
                    </a>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
