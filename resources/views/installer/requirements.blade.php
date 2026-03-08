@extends('installer.layout')

@section('content')
    <div>
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Server Requirements</h2>
        <p class="text-gray-600 mb-6">Checking if your server meets the minimum requirements for the application.</p>

        <div class="bg-white border rounded shadow-sm overflow-hidden mb-6">
            <table class="w-full text-left border-collapse">
                <tbody>
                    <tr class="border-b bg-gray-50">
                        <td class="p-3 font-semibold text-gray-700">PHP Version</td>
                        <td class="p-3 font-semibold text-gray-700 text-right">Required: 8.1+</td>
                        <td class="p-3 text-right">
                            @if(version_compare(phpversion(), '8.1', '>='))
                                <span class="text-green-600 font-bold">&#10004; {{ phpversion() }}</span>
                            @else
                                <span class="text-red-600 font-bold">&#10008; {{ phpversion() }}</span>
                            @endif
                        </td>
                    </tr>
                    @foreach($requirements as $ext => $enabled)
                        <tr class="border-b">
                            <td class="p-3 text-gray-700" colspan="2">{{ ucfirst($ext) }} Extension</td>
                            <td class="p-3 text-right">
                                @if($enabled)
                                    <span class="text-green-600 font-bold">&#10004;</span>
                                @else
                                    <span class="text-red-600 font-bold">&#10008;</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('installer.welcome') }}" class="text-gray-600 hover:underline px-4 py-2 border rounded">&larr;
                Back</a>

            @if($allRequirementsMet)
                <a href="{{ route('installer.permissions') }}"
                    class="bg-blue-600 text-white font-semibold py-2 px-6 rounded hover:bg-blue-700">Next Step &rarr;</a>
            @else
                <button disabled title="Please fix the requirements to proceed"
                    class="bg-gray-400 text-white font-semibold py-2 px-6 rounded cursor-not-allowed">Next Step &rarr;</button>
            @endif
        </div>
    </div>
@endsection