<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madrasa Management System - Installer</title>
    <!-- Add Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (via CDN for simplicity in installer) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .step-active {
            color: #2563eb;
            font-weight: 600;
        }

        .step-inactive {
            color: #9ca3af;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

    <div class="max-w-3xl w-full bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-blue-600 p-6 text-center text-white">
            <h1 class="text-3xl font-bold">Madrasa Management System</h1>
            <p class="mt-2 text-blue-100">Automatic Web Installer</p>
        </div>

        <div class="flex flex-col md:flex-row">
            <!-- Sidebar / Steps -->
            <div class="w-full md:w-1/3 bg-gray-50 p-6 border-r border-gray-200">
                <ul class="space-y-4">
                    <li
                        class="{{ Route::is('installer.welcome') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.welcome') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">1</span>
                        Welcome
                    </li>
                    <li
                        class="{{ Route::is('installer.requirements') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.requirements') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">2</span>
                        Server Requirements
                    </li>
                    <li
                        class="{{ Route::is('installer.permissions') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.permissions') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">3</span>
                        Permissions
                    </li>
                    <li
                        class="{{ Route::is('installer.database') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.database') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">4</span>
                        Database Setup
                    </li>
                    <li class="{{ Route::is('installer.admin') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.admin') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">5</span>
                        Admin Setup
                    </li>
                    <li class="{{ Route::is('installer.finish') ? 'step-active' : 'step-inactive' }} flex items-center">
                        <span
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 text-sm {{ Route::is('installer.finish') ? 'border-blue-600 text-blue-600' : 'border-gray-400' }}">6</span>
                        Finish
                    </li>
                </ul>
            </div>

            <!-- Content Area -->
            <div class="w-full md:w-2/3 p-8">
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

</body>

</html>