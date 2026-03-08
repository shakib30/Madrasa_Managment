@extends('installer.layout')

@section('content')
    <div>
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Database Configuration</h2>
        <p class="text-gray-600 mb-6">Enter your database connection details below. Make sure the database exists before
            proceeding.</p>

        <form action="{{ route('installer.database.save') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="app_name" class="block text-sm font-medium text-gray-700">App Name</label>
                    <input type="text" name="app_name" id="app_name"
                        value="{{ old('app_name', env('APP_NAME', 'Madrasa App')) }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="db_host" class="block text-sm font-medium text-gray-700">Database Host</label>
                    <input type="text" name="db_host" id="db_host" value="{{ old('db_host', '127.0.0.1') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="db_port" class="block text-sm font-medium text-gray-700">Database Port</label>
                    <input type="text" name="db_port" id="db_port" value="{{ old('db_port', '3306') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="db_database" class="block text-sm font-medium text-gray-700">Database Name</label>
                    <input type="text" name="db_database" id="db_database" value="{{ old('db_database', 'madrasa_db') }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="db_username" class="block text-sm font-medium text-gray-700">Database Username</label>
                    <input type="text" name="db_username" id="db_username" value="{{ old('db_username', 'root') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="db_password" class="block text-sm font-medium text-gray-700">Database Password</label>
                    <input type="password" name="db_password" id="db_password"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <p class="text-xs text-gray-500 mt-1">Leave blank if no password is set (e.g., typical local XAMPP/WAMP
                        setups).</p>
                </div>
            </div>

            <div class="mt-6 flex items-center p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400"
                role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Please note:</span> Clicking "Save & Install" may take a minute or two as it
                    imports the starter database. Please be patient and do not refresh the page.
                </div>
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('installer.permissions') }}"
                    class="text-gray-600 hover:underline px-4 py-2 border rounded">&larr; Back</a>
                <button type="submit"
                    onclick="this.innerHTML='Installing... Please wait.'; this.disabled=true; this.form.submit();"
                    class="bg-blue-600 text-white font-semibold py-2 px-6 rounded hover:bg-blue-700">Save & Install
                    &rarr;</button>
            </div>
        </form>
    </div>
@endsection