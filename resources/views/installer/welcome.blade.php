@extends('installer.layout')

@section('content')
    <div class="text-center">
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Welcome to the Setup Wizard</h2>
        <p class="text-gray-600 mb-8">This wizard will guide you through the process of setting up the Madrasa Management
            System on your server. Before getting started, you will need to know your database credentials.</p>

        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-8 text-left text-gray-700">
            <h3 class="font-semibold mb-2">You will need the following items:</h3>
            <ul class="list-disc pl-5 space-y-1">
                <li>Database Host (usually <code>127.0.0.1</code> or <code>localhost</code>)</li>
                <li>Database Name</li>
                <li>Database Username</li>
                <li>Database Password</li>
            </ul>
        </div>

        <a href="{{ route('installer.requirements') }}"
            class="inline-block bg-blue-600 text-white font-semibold py-2 px-6 rounded hover:bg-blue-700 transition duration-200">
            Start Installation <span class="ml-2">&rarr;</span>
        </a>
    </div>
@endsection