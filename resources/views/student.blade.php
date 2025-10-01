@extends('components.layout')

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-lg">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Class</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Address</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-gray-700">
            @foreach ($students as $student)
            <tr class="hover:bg-gray-100">
                <td class="px-6 py-4">{{ $student->id }}</td>
                <td class="px-6 py-4">{{ $student->name }}</td>
                <td class="px-6 py-4">{{ $student->classroom->name_classroom ?? '-' }}</td>
                <td class="px-6 py-4">{{ $student->email }}</td>
                <td class="px-6 py-4">{{ $student->address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
