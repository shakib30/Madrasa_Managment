@extends('installer.layout')

@section('content')
    <div class="text-center py-8">
        <div class="mb-6 flex justify-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <h2 class="text-3xl font-bold mb-4 text-gray-800">Installation Complete!</h2>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">Madrasa Management System has been successfully installed on your
            server. You can now log in using the admin account you just created.</p>

        <div
            class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded text-sm mb-8 text-left max-w-md mx-auto">
            <strong>Security Notice:</strong> To prevent unauthorized re-installation, the installer has been disabled. If
            you ever need to reinstall, you must manually delete the <code>storage/installed</code> file.
        </div>

        <a href="{{ url('/') }}"
            class="inline-block bg-blue-600 text-white font-bold py-3 px-8 rounded hover:bg-blue-700 transition duration-200">
            Go to Application
        </a>
    </div>
@endsection