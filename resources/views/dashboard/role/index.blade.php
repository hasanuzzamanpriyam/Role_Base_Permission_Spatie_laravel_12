<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6">
                <a href="{{ route('roles.create') }}"
                    class="bg-gray-500 text-white hover:bg-gray-300 font-bold py-2 px-4 rounded mb-4 inline-block">
                    Create Role
                </a>
            </div>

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
                    <table class="w-full text-sm text-gray-500 dark:text-gray-400 my-4 text-center">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:text-gray-600">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    name
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    permission
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Date
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr class="bg-white border-b border-gray-200">
                                    <td scope="row" class="px-6 py-4 text-gray-600 font-medium whitespace-nowrap">
                                        {{ $role->name }}
                                    </td>
                                    <td scope="row" class="px-6 py-4 text-gray-600 font-medium whitespace-nowrap">
                                        {{ $role->permissions->pluck('name')->implode(', ') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $role->created_at->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('roles.edit', $role->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 me-2">Edit</a>
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-indigo-600 hover:text-indigo-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <h3>No Roles</h3>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
