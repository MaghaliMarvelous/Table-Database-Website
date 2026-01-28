<x-admin.admin-layout>
    <style>[x-cloak] { display: none !important; }</style>
    <x-slot:judul>{{ $title ?? 'Data Classrooms' }}</x-slot:judul>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">

        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-200 text-green-900">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-200 text-red-900">
                <strong>Error:</strong> Please fix the fields below.
            </div>
        @endif

        <div 
            class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden"
            x-data="{
                openAddModal: {{ $errors->has('name_classroom') && old('_action') == 'add' ? 'true' : 'false' }},
                openEditModal: {{ $errors->has('name_classroom') && old('_action') == 'edit' ? 'true' : 'false' }},
                editUrl: '',
                editData: {}
            }"
        >

            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">

                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Classroom List
                    </h2>

                    {{-- ADD BUTTON (ORIGINAL PLACE) --}}
                    <button
                        @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        + Add Classroom
                    </button>
                </div>

                {{-- SEARCH (PRESS ENTER, BELOW TITLE) --}}
                <form method="GET" action="{{ route('classroom.index') }}" class="mt-3 max-w-md">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search students in classroom..."
                        class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300
                               focus:ring focus:ring-blue-300
                               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                </form>

            </div>

            <div x-cloak x-show="openAddModal" x-transition 
                class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">

                    <button @click="openAddModal = false"
                        class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                    @include('admin.classroom.create')
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Class</th>
                            <th class="px-4 py-3">Students</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($classrooms as $classroom)
                            @php
                                $dropdownId = 'classroom-dropdown-' . $classroom->id;
                                $buttonId = $dropdownId . '-button';
                            @endphp

                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">{{ $classroom->name_classroom }}</td>

                                <td class="px-4 py-3">
                                    @foreach ($classroom->students as $student)
                                        {{ $student->name }} <br>
                                    @endforeach
                                </td>

                                <td class="px-4 py-3 flex items-center justify-end">

                                    {{-- BUTTON DROPDOWN --}}
                                    <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                        class="inline-flex items-center p-0.5 text-sm text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100">
                                        <svg class="w-5 h-5" fill="currentColor">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>

                                    <div id="{{ $dropdownId }}"
                                        class="hidden z-10 w-44 bg-white rounded shadow dark:bg-gray-700">

                                        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                            <li>
                                                <button 
                                                    @click.stop="
                                                        openEditModal = true;
                                                        editUrl = '{{ route('classroom.update', $classroom->id) }}';
                                                        editData = { name_classroom: '{{ $classroom->name_classroom }}' };
                                                    "
                                                    class="block w-full text-left py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    Edit
                                                </button>
                                            </li>
                                        </ul>

                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>


            @include('admin.classroom.edit')

        </div>

    </section>
</x-admin.admin-layout>
