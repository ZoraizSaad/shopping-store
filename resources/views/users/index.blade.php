<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <x-page-header
                title="User Management"
                subtitle="View all registered users."
            />

            <x-flash-message />

            <x-card>

                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">

                    <h2 class="text-lg font-semibold text-gray-800">
                        All Users
                    </h2>

                    <span class="text-sm text-gray-500">
                        {{ $users->total() }} total
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-center">

                        <thead class="bg-gray-50 text-gray-600 text-sm">

                            <tr>
                                <th class="px-6 py-4 font-semibold">Name</th>
                                <th class="px-6 py-4 font-semibold">Email</th>
                                <th class="px-6 py-4 font-semibold">Phone</th>
                                <th class="px-6 py-4 font-semibold">Address</th>
                                <th class="px-6 py-4 font-semibold">Role</th>
                                <th class="px-6 py-4 font-semibold">Actions</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100" data-ajax-table-body>

                            @forelse ($users as $user)

                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-3">

                                            <x-avatar :name="$user->name" />

                                            <span class="font-semibold text-gray-800">
                                                {{ $user->name }}
                                            </span>

                                        </div>

                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $user->phone ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $user->address ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <x-role-badge :role="$user->role" />

                                    </td>

                                    <td class="px-6 py-4">

                                        <form action="{{ route('users.destroy', $user) }}"
                                            method="POST"
                                            data-ajax-delete
                                            data-confirm="Delete {{ e($user->name) }}? This cannot be undone."
                                            data-confirm-title="Delete user">

                                            @csrf
                                            @method('DELETE')

                                            <x-danger-button>
                                                Delete
                                            </x-danger-button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                                        No users found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                @if ($users->hasPages())

                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $users->links() }}
                    </div>

                @endif

            </x-card>

        </div>

    </div>

</x-app-layout>
