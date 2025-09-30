<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Roles') }}</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">{{ __('Welcome to the roles management page') }}</p>
    </div>

    <div class="mb-4">
        <a href="" class="bg-ink text-leaf hover:bg-one inline-block rounded px-4 py-2">
            {{ __('Create New Role') }}
        </a>
    </div>
    <x-table-component>
        <x-slot name="head">
            <x-table.heading>{{ __('Name') }}</x-table.heading>
            <x-table.heading>{{ __('Permissions') }}</x-table.heading>
            <x-table.heading>{{ __('Actions') }}</x-table.heading>
        </x-slot>
        <x-slot name="body">
            @foreach ($roles as $role)
                <x-table.row>
                    <x-table.cell>{{ $role->name }}</x-table.cell>
                    <x-table.cell>
                        @foreach ($role->permissions as $permission)
                            <span
                                class="mb-1 mr-1 inline-block rounded-full bg-gray-200 px-2 py-1 text-xs text-gray-800">{{ $permission->name }}</span>
                        @endforeach
                    </x-table.cell>
                    <x-table.cell>
                        <a href="" class="mr-2 text-blue-600 hover:underline">{{ __('Edit') }}</a>
                        <form action="" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline"
                                onclick="return confirm('{{ __('Are you sure you want to delete this role?') }}')">{{ __('Delete') }}</button>
                        </form>
                    </x-table.cell>
                </x-table.row>
            @endforeach
        </x-slot>
    </x-table-component>

</x-layouts.app>
