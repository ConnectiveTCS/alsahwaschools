<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Users</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">Welcome to the users management page</p>
    </div>
    <x-table-component>
        <x-slot name="head">
            <x-table.heading>Name</x-table.heading>
            <x-table.heading>Email</x-table.heading>
            <x-table.heading>Role</x-table.heading>
            <x-table.heading class="sticky right-0 bg-gray-50 dark:bg-gray-900">Actions</x-table.heading>
        </x-slot>
        <x-slot name="body">
            @foreach ($users as $user)
                <x-table.row>
                    <x-table.cell>{{ $user->name }}</x-table.cell>
                    <x-table.cell>{{ $user->email }}</x-table.cell>
                    <x-table.cell>
                        <form action="{{ route('users.update', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="role_id" onchange="this.form.submit()"
                                class="rounded border border-gray-300 px-2 py-1 focus:border-blue-300 focus:outline-none focus:ring dark:bg-gray-700 dark:text-gray-200">
                                <option value="">Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $user->roles->contains($role->id) ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </x-table.cell>
                    <x-table.cell class="sticky right-0 bg-white dark:bg-gray-800">
                        <a href="{{ route('users.show', $user->id) }}"
                            class="mr-2 text-green-600 hover:underline">Show</a>
                            <a href="{{ route('users.edit', $user->id) }}"
                                class="mr-2 text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline"
                                onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                        </form>
                    </x-table.cell>
                </x-table.row>
            @endforeach
        </x-slot>
    </x-table-component>
    <div class="mt-4">
        {{ $users->links() }}
    </div>

</x-layouts.app>
