<x-admin.admin-layout>
    <style>[x-cloak] { display: none !important; }</style>

    <x-slot:judul>{{ $title ?? 'Data Guru' }}</x-slot:judul>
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
                editData: {
                    name: '',
                    email: '',
                    subject_id: '',
                    phone: '',
                    address: ''
                }
            }"
        >

            {{-- HEADER --}}
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">

                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Teacher List
                    </h2>

                    {{-- ADD BUTTON (ORIGINAL POSITION) --}}
                    <button
                        @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        + Add Teacher
                    </button>
                </div>

                {{-- SEARCH --}}
                <form method="GET" action="{{ route('teacher.index') }}" class="mt-3 max-w-md">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name, email, subject, phone, address..."
                        class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300
                               focus:ring focus:ring-blue-300
                               dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </form>

            </div>

            {{-- ADD MODAL --}}
            <div x-cloak x-show="openAddModal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                    <button @click="openAddModal = false" class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                    <form action="{{ route('teacher.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add Teacher</h3>

                        <div class="grid gap-4">
                            <div>
                                <label class="block mb-2 text-sm font-medium">Name</label>
                                <input type="text" name="name" required class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium">Email</label>
                                <input type="email" name="email" required class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium">Subject</label>
                                <select name="subject_id" class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium">Phone</label>
                                <input type="text" name="phone" class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium">Address</label>
                                <textarea name="address" rows="2" class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white"></textarea>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="openAddModal = false" class="px-4 py-2 border rounded-md">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Subject</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Address</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3">
                                    {{ ($teachers->currentPage() - 1) * $teachers->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-4 py-3">{{ $teacher->name }}</td>
                                <td class="px-4 py-3">{{ $teacher->email }}</td>
                                <td class="px-4 py-3">{{ $teacher->subject->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $teacher->phone ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $teacher->address ?? '-' }}</td>

                                <td class="px-4 py-3 text-right" x-data="{ openMenu:false }">
                                    <button @click="openMenu = !openMenu">⋮</button>

                                    <div x-show="openMenu" @click.away="openMenu=false"
                                         class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-700 rounded shadow z-50">
                                        <button
                                            @click="
                                                openEditModal=true;
                                                editUrl='{{ route('teacher.update',$teacher->id) }}';
                                                editData={
                                                    name:'{{ $teacher->name }}',
                                                    email:'{{ $teacher->email }}',
                                                    subject_id:'{{ $teacher->subject_id }}',
                                                    phone:'{{ $teacher->phone }}',
                                                    address:'{{ $teacher->address }}'
                                                };
                                                openMenu=false;
                                            "
                                            class="block w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            Edit
                                        </button>

                                        <button
                                            @click="
                                                deleteUrl='{{ route('teacher.destroy',$teacher->id) }}';
                                                openDeleteModal=true;
                                                openMenu=false;
                                            "
                                            class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No teachers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-4">
                {{ $teachers->links() }}
            </div>

        </div>
    </section>
</x-admin.admin-layout>
