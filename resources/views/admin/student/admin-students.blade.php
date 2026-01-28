<x-admin.admin-layout>
    <style>[x-cloak] { display: none !important; }</style>

    <x-slot:judul>{{ $title ?? 'Data Students' }}</x-slot:judul>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">

        <div
            class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden"
            x-data="{
                openAddModal: false,
                openEditModal: false,
                openDeleteModal: false,
                deleteUrl: '',
                editUrl: '',
                editData: {}
            }"
        >

            {{-- ================= TOP BAR (ORIGINAL POSITION) ================= --}}
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">

                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Student List
                    </h2>

                    {{-- ADD BUTTON (ORIGINAL PLACE) --}}
                    <button
                        @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        + Add Student
                    </button>
                </div>

                {{-- SEARCH (PRESS ENTER, BELOW TITLE) --}}
                <form method="GET" action="{{ route('admin.students.index') }}" class="mt-3 max-w-md">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name, birthday, classroom, email, address..."
                        class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300
                               focus:ring focus:ring-blue-300
                               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                </form>

            </div>

            {{-- ================= ADD MODAL ================= --}}
            <div x-cloak x-show="openAddModal" x-transition
                class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">

                    <button @click="openAddModal = false"
                        class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                    @include('admin.student.create', ['classrooms' => $classrooms])

                </div>
            </div>

            {{-- ================= TABLE ================= --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                    <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Birthday</th>
                            <th class="px-4 py-3">Classroom</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Address</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            @php
                                $dropdownId = 'student-dropdown-' . $student->id;
                                $buttonId = $dropdownId . '-button';
                            @endphp

                            <tr class="border-b dark:border-gray-700">

                                <td class="px-4 py-3">
                                    {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-4 py-3">{{ $student->name }}</td>
                                <td class="px-4 py-3">{{ $student->date_of_birth }}</td>
                                <td class="px-4 py-3">{{ $student->classroom->name_classroom ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $student->email }}</td>
                                <td class="px-4 py-3">{{ $student->address }}</td>

                                <td class="px-4 py-3 flex items-center justify-end">

                                    {{-- DROPDOWN BUTTON --}}
                                    <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                        class="inline-flex items-center p-0.5 text-sm text-gray-500
                                               hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0z
                                                   M12 10a2 2 0 11-4 0 2 2 0 014 0z
                                                   M16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>

                                    {{-- DROPDOWN MENU --}}
                                    <div id="{{ $dropdownId }}"
                                        class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow
                                               dark:bg-gray-700 dark:divide-gray-600">

                                        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                            <li>
                                                <button
                                                    @click.stop="
                                                        openEditModal = true;
                                                        editUrl = '{{ route('admin.students.update', $student->id) }}';
                                                        editData = {
                                                            name: '{{ $student->name }}',
                                                            classroom_id: '{{ $student->classroom_id }}',
                                                            email: '{{ $student->email }}',
                                                            address: '{{ $student->address }}',
                                                            date_of_birth: '{{ $student->date_of_birth }}',
                                                        };
                                                    "
                                                    class="block w-full text-left py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    Edit
                                                </button>
                                            </li>
                                        </ul>

                                        <div class="py-1">
                                            <button
                                                @click.stop="
                                                    deleteUrl = '{{ route('admin.students.destroy', $student->id) }}';
                                                    openDeleteModal = true
                                                "
                                                class="block w-full text-left py-2 px-4 text-sm text-red-600
                                                       hover:bg-gray-100 dark:hover:bg-gray-600">
                                                Delete
                                            </button>
                                        </div>

                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- ================= PAGINATION ================= --}}
            <div class="p-4">
                {{ $students->links() }}
            </div>

            {{-- ================= MODALS ================= --}}
            @include('admin.student.edit', ['classrooms' => $classrooms])
            @include('admin.student.delete')

        </div>
    </section>

</x-admin.admin-layout>
