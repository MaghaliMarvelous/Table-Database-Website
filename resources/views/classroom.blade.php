@extends('components.layout')

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-lg">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama Kelas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Created At</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Student List</th>

                
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-gray-700">

            @foreach ($classrooms as $classroom)
            <tr class="hover:bg-gray-100">
                <td class="px-6 py-4">{{ $classroom['id'] }}</td>
                <td class="px-6 py-4">{{ $classroom->name_classroom }}</td>
                 <td class="px-6 py-4">{{ $classroom->created_at->format('d-m-Y H:i') }}</td>
                 <td class="px-6 py-4">
                    @foreach ($classroom -> students as $student)
                        <li>{{ $student->name }}</li>
                    @endforeach
                 </td>
            </tr>
            @endforeach

            
        </tbody>
    </table>
</div>
@endsection

