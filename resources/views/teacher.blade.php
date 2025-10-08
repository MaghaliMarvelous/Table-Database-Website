@extends('components.layout')

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-lg">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Subject</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Address</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-gray-700">
            @foreach ($teachers as $teacher)
            <tr class="hover:bg-gray-100">
                <td class="px-6 py-4">{{ $teacher->id }}</td>
                <td class="px-6 py-4">{{ $teacher->name }}</td>
                <td class="px-6 py-4">{{ $teacher->subject }}</td>
                <td class="px-6 py-4">{{ $teacher->phone }}</td>
                <td class="px-6 py-4">{{ $teacher->email }}</td>
                <td class="px-6 py-4">{{ $teacher->address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
