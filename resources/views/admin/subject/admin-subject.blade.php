<x-admin.admin-layout>
    <style>[x-cloak] { display: none !important; }</style>

    <x-slot:judul>{{ $title ?? 'Subject List' }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div
            class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden"
            x-data="{
                openAddModal: false,
                openEditModal: false,
                editUrl: '',
                editData: { name:'', description:'' }
            }"
        >

            {{-- ================= TOP BAR ================= --}}
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">

                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Subject List
                    </h2>

                    {{-- ADD BUTTON (ORIGINAL POSITION) --}}
                    <button
                        @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        + Add Subject
                    </button>
                </div>

                {{-- SEARCH (ENTER TO SEARCH) --}}
                <form method="GET" action="{{ route('subject.index') }}" class="mt-3 max-w-md">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search subject, description, teacher name..."
                        class="w-full px-3 py-2 text-sm rounded-lg border
                               border-gray-300 focus:ring focus:ring-blue-300
                               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                </form>

            </div>

            {{-- ================= ADD MODAL ================= --}}
            <div x-cloak x-show="openAddModal" x-transition
                 class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-xl p-6 relative">
                    <button @click="openAddModal = false"
                            class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                    @include('admin.subject.create')
                </div>
            </div>

            {{-- ================= EDIT MODAL ================= --}}
            <div x-cloak x-show="openEditModal" x-transition
                 class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-xl p-6 relative">
                    <button @click="openEditModal = false"
                            class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                    <form :action="editUrl" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Edit Subject
                        </h3>

                        <div>
                            <label class="block text-sm font-medium">Name</label>
                            <input type="text" name="name" x-model="editData.name"
                                   class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Description</label>
                            <textarea name="description" rows="3"
                                      x-model="editData.description"
                                      class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:text-white"></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ================= TABLE ================= --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600 dark:text-gray-300">

                    <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Teachers</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr class="border-b dark:border-gray-700">

                                {{-- PAGINATION SAFE NUMBER --}}
                                <td class="px-4 py-3">
                                    {{ ($subjects->currentPage() - 1) * $subjects->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-4 py-3 font-medium">
                                    {{ $subject->name }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $subject->description ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    @forelse ($subject->teachers as $teacher)
                                        <div>• {{ $teacher->name }}</div>
                                    @empty
                                        <span class="italic text-gray-400">No teachers</span>
                                    @endforelse
                                </td>

                                {{-- ACTION --}}
                                <td class="px-4 py-3 text-right" x-data="{ open:false }">
                                    <button @click="open = !open"
                                            class="p-1 text-gray-600 hover:text-gray-900">
                                        ⋮
                                    </button>

                                    <div x-show="open" @click.away="open=false"
                                         class="absolute right-4 mt-2 w-40 bg-white
                                                dark:bg-gray-700 rounded shadow z-50">

                                        <button
                                            @click="
                                                openEditModal = true;
                                                editUrl = '{{ route('subject.update', $subject->id) }}';
                                                editData = {
                                                    name: '{{ $subject->name }}',
                                                    description: '{{ $subject->description }}'
                                                };
                                                open = false;
                                            "
                                            class="block w-full text-left px-4 py-2
                                                   hover:bg-gray-100 dark:hover:bg-gray-600">
                                            Edit
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">
                                    No subjects found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- ================= PAGINATION ================= --}}
            <div class="p-4">
                {{ $subjects->links() }}
            </div>

        </div>
    </section>
</x-admin.admin-layout>
