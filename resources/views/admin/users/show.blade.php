<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">User View</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">View User Details</p>
    </div>
    <div class="mx-auto max-w-md rounded-lg bg-white p-6 shadow-md dark:bg-gray-800">
        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Name: {{ $user->name }}</h2>
        </div>
        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Email: {{ $user->email }}</h2>
        </div>
        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Roles:</h2>
            @if($user->roles->isEmpty())
                <p class="text-gray-600 dark:text-gray-400">No roles assigned.</p>
            @else
                <ul class="list-disc list-inside">
                    @foreach ($user->roles as $role)
                        <li class="text-gray-600 dark:text-gray-400">{{ $role->name }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Reset Password:</h2>
            <form action="{{ route('users.resetPassword', $user->id) }}" method="POST" class="mt-2">
                @csrf
                @method('PUT')
                <button type="submit"
                    class="rounded-md mb-4 cursor-pointer border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    onclick="return confirm('Are you sure you want to reset the password for this user?')">
                    Reset Password
                </button>
            </form>
        </div>
        <div class="flex justify-between">
            <a href="{{ route('users.index') }}"
                class="rounded-md border border-gray-300 bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                Back to Users
            </a>
            <a href="{{ route('users.edit', $user->id) }}"
                class="rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Edit User
            </a>
        </div>

</x-layouts.app>
