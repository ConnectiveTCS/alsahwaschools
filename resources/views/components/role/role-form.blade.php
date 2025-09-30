{{-- Role Form Component --}}
@props([
    'role' => null,
    'permissions' => [],
    'action' => '',
    'method' => 'POST',
    'submitLabel' => __('Save'),
    'cancelUrl' => null,
    'cancelLabel' => __('Cancel'),
])
@php
    $isEdit = $role !== null;
    $roleName = $isEdit ? $role->name : '';
    $rolePermissions = $isEdit ? $role->permissions->pluck('id')->toArray() : [];
@endphp
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
    <form action="{{ $action }}" method="POST" x-on:submit="formSubmitted = true" x-bind:class="{ 'opacity-50 pointer-events-none': formSubmitted }">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="mb-4">
            <label for="name" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">{{ __('Role Name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $roleName) }}" required
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:text-gray-200"
                placeholder="{{ __('Enter role name') }}">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="permissions" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">{{ __('Permissions') }}</label>
            <select name="permissions[]" id="permissions" multiple
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:text-gray-200"
                size="10">
                @foreach ($permissions as $permission)
                    <option value="{{ $permission->id }}" {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'selected' : '' }}>
                        {{ $permission->name }}
                    </option>
                @endforeach
            </select>
            @error('permissions')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit"
                class="bg-ink text-leaf hover:text-cerulean px-4 py-2 rounded hover:bg-one focus:outline-none focus:ring">{{ $submitLabel }}</button>
            @if ($cancelUrl)
                <a href="{{ $cancelUrl }}"
                    class="text-gray-600 dark:text-gray-300 hover:underline">{{ $cancelLabel }}</a>
            @endif
        </div>
    </form>
</div>
