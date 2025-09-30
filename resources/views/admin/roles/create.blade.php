<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Roles') }}</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">{{ __('Welcome to the roles management page') }}</p>
    </div>
    <x-role-form
        :action="route('roles.store')"
        :permissions="$permissions"
        :cancelUrl="route('roles.index')"
        submitLabel="{{ __('Create Role') }}"
        cancelLabel="{{ __('Back to Roles') }}"
    />

</x-layouts.app>
