<x-admin.admin-layout>
  <style>[x-cloak] { display: none !important; }</style>
  <x-slot:judul>{{ $title ?? 'Dashboard' }}</x-slot:judul>
   <div class="p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-bold text-gray-800">Welcome to Admin Dashboard</h1>
    <p class="mt-2 text-gray-600">Halaman ini menggunakan komponen layout utama.</p>
  </div>
</x-admin.admin-layout>
