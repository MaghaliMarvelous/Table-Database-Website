<div x-cloak x-show="openEditModal" x-transition
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">

        <button @click="openEditModal = false"
            class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

        <form x-bind:action="editUrl" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                Edit Classroom
            </h3>

            {{-- Validation error --}}
            @error('name_classroom')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            <div>
                <label class="block text-sm font-medium">Class Name</label>

                <input type="text"
                    name="name_classroom"
                    x-model="editData.name_classroom"
                    required
                    class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
            </div>

            <input type="hidden" name="_action" value="edit">

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
                    Update
                </button>
            </div>
        </form>

    </div>
</div>
