{{-- filepath: resources/views/subject.blade.php --}}
@extends('components.layout')

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-lg">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Description</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Created At</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Teachers</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-gray-700">
            @foreach ($subjects as $subject)
            <tr class="hover:bg-gray-100">
                <td class="px-6 py-4">{{ $subject->id }}</td>
                <td class="px-6 py-4">{{ $subject->name }}</td>
                <td class="px-6 py-4">{{ $subject->description }}</td>
                <td class="px-6 py-4">{{ $subject->created_at->format('d-m-Y H:i') }}</td>
                <td class="px-6 py-4">
                    <ul>
                        @foreach ($subject->teachers as $teacher)
                            <li>{{ $teacher->name }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection