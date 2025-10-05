<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin dashbord</title>
    @vite('resources\css\app.css')
</head>
<body>
<nav class="bg-white shadow-md w-full fixed top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <!-- Logo / Title -->
        <div class="text-xl font-semibold text-gray-800">
            Quiz System
        </div>

        <!-- Menu Button (Mobile) -->
        <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Menu Links -->
        <div id="menu" class="hidden md:flex space-x-6 text-gray-700 font-medium">
            <a href="#" class="hover:text-blue-600">Categories</a>
            <a href="#" class="hover:text-blue-600">Quiz</a>
            <a href="#" class="hover:text-blue-600">Welcome anil</a>
            <a href="#" class="hover:text-blue-600">Login</a>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden flex flex-col space-y-2 px-4 pb-3 bg-white shadow-md">
        <a href="#" class="hover:text-blue-600">Categories</a>
        <a href="#" class="hover:text-blue-600">Quiz</a>
        <a href="#" class="hover:text-blue-600">Welcome anil</a>
        <a href="#" class="hover:text-blue-600">Login</a>
    </div>
</nav>


<script>
    const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('mobile-menu');
  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>
</body>
</html>
