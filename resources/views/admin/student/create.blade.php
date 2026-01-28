<form action="{{ route('admin.students.store') }}" method="POST" class="space-y-4">
    @csrf
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
        Add Student
    </h3>

    <div class="grid gap-4 sm:grid-cols-1">

        <div>
            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Name
            </label>
            <input type="text" name="name" id="name" required
                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label for="classroom" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Classroom
            </label>
            <select id="classroom" name="classroom_id" required
                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                <option value="">-- Select Classroom --</option>
                @foreach ($classrooms as $classroom)
                    <option value="{{ $classroom->id }}">
                        {{ $classroom->name_classroom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Email
            </label>
            <input type="email" name="email" id="email" required
                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label for="address" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Address
            </label>
            <input type="text" name="address" id="address" required
                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label for="date_of_birth" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Date of Birth
            </label>
            <input type="date" name="date_of_birth" id="date_of_birth" required
                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
        </div>

    </div>

    <div class="flex justify-end space-x-2">
        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
            Save
        </button>
    </div>
</form>
