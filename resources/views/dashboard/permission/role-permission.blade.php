<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permissions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="toast">
                    <div class="toast-header">
                        <strong class="mr-auto">{{ session('success') }}</strong>
                        <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="toast-body">
                        {{ session('toast') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="toast">
                    <div class="toast-header">
                        <strong class="mr-auto">{{ session('error') }}</strong>
                        <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="toast-body">
                        {{ session('toast') }}
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="relative overflow-x-auto">
                    <form action="{{ route('sync.role-permissions') }}" method="POST">
                        @csrf
                        <table class="w-full text-sm text-gray-500 dark:text-gray-400 my-4 text-center">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:text-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        Permission name
                                    </th>
                                    @forelse ($roles as $role)
                                        <th scope="col" class="px-6 py-3">
                                            {{ $role->name }}
                                        </th>
                                    @empty
                                        <h3>No Roles</h3>
                                    @endforelse
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($permissions as $key => $permission)
                                    <tr class="bg-white border-b border-gray-200">
                                        <td scope="row"
                                            class="px-6 py-4 text-gray-600 font-medium whitespace-nowrap">
                                            {{ $permission->name }}
                                        </td>

                                        @forelse ($roles as $role)
                                            <td class="px-6 py-4">
                                                <input type="checkbox" name="roles[{{ $role->name }}][permissions][]"
                                                    value="{{ $permission->name }}"
                                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            </td>
                                        @empty
                                            <h3>No Roles</h3>
                                        @endforelse

                                    </tr>

                                @empty
                                    <h3>No Permissions</h3>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="flex items-center justify-between">
                            <button
                                class="bg-gray-500 text-white hover:bg-gray-300 font-bold py-2 px-4 rounded mb-4 inline-block"
                                type="submit">
                                Sync Permission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
