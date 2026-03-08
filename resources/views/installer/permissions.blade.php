@extends('installer.layout')

@section('content')
    <div>
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Folder Permissions</h2>
        <p class="text-gray-600 mb-6">Checking if the required folders have write permissions.</p>

        <div class="bg-white border rounded shadow-sm overflow-hidden mb-6">
            <table class="w-full text-left border-collapse">
                <tbody>
                    @foreach($permissions as $folder => $isWritable)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-gray-700 font-mono text-sm">{{ $folder }}</td>
                            <td class="p-3 text-right">
                                @if($isWritable)
                                    <span class="text-green-600 font-bold text-sm bg-green-100 px-2 py-1 rounded">Writable
                                        (775/777)</span>
                                @else
                                    <span class="text-red-600 font-bold text-sm bg-red-100 px-2 py-1 rounded">Not Writable</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(!$allPermissionsGranted)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            You need to grant write permissions (usually 775 or 777) to the folders marked in red to continue.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="flex justify-between mt-6">
            <a href="{{ route('installer.requirements') }}"
                class="text-gray-600 hover:underline px-4 py-2 border rounded">&larr; Back</a>

            @if($allPermissionsGranted)
                <a href="{{ route('installer.database') }}"
                    class="bg-blue-600 text-white font-semibold py-2 px-6 rounded hover:bg-blue-700">Next Step &rarr;</a>
            @else
                <button disabled class="bg-gray-400 text-white font-semibold py-2 px-6 rounded cursor-not-allowed">Next Step
                    &rarr;</button>
            @endif
        </div>
    </div>
@endsection