<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-sm">
        <h2 class="text-2xl font-semibold text-center mb-6">Admin Login</h2>

@error('user')
<span class="text-red-500 text-center text-2xl font-semibold">{{ $message }}</span>
@enderror

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="adminName" class="block text-gray-700 text-sm font-medium mb-1">Admin name</label>
                <input type="text" id="adminName" placeholder="Enter Admin name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" name="name" value="{{ old('name') }}">
                  @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

            </div>

            <div>
                <label for="password" class="block text-gray-700 text-sm font-medium mb-1">Password</label>
                <input type="password" id="password" placeholder="Enter Admin password" name="password" value="{{ old('password') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-500 text-white font-medium py-2 rounded-lg hover:bg-blue-600 transition duration-200">
                Login
            </button>
        </form>
    </div>

</body>

</html>
