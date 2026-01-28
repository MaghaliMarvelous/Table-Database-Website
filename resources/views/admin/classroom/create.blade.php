<form action="{{ route('classroom.store') }}" method="POST" class="space-y-4">
    @csrf
    <input type="hidden" name="_action" value="add">

    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Add Classroom</h3>

    @if (session('success'))
        <p class="text-green-600 text-sm mb-2">{{ session('success') }}</p>
    @endif

    @error('name_classroom')
        <p class="text-red-500 text-sm mb-1">{{ $message }}</p>
    @enderror

    <div>
        <label class="block text-sm font-medium">Class Name</label>
        <input 
            type="text" 
            name="name_classroom"
            value="{{ old('name_classroom') }}" 
            required
            class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
    </div>

    <div class="flex justify-end space-x-2">
        <button type="button"
            @click="openAddModal = false"
            class="px-4 py-2 border rounded-md text-gray-600 dark:text-gray-300">
            Cancel
        </button>

        <button type="submit"
            class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
            Save
        </button>
    </div>
</form>
