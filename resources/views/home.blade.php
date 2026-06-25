<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Task Management System</title>
</head>
<body>
    <h1 class="text-2xl font-bold text-center text-cyan-500">Task Management System</h1>
    <div class="flex justify-center items-center h-screen">
        <form action="" method="POST" class="bg-white p-8 rounded shadow-md w-96 flex flex-col">
            @csrf
            <h2 class="text-xl font-bold mb-4 text-center">Login</h2>
            <input type="text" name="username" placeholder="Email or Username" class="border border-gray-300 rounded px-4 py-2 mb-4">
            <input type="password" name="password" placeholder="Enter Password" class="border border-gray-300 rounded px-4 py-2 mb-4">
            <button type="submit" class="bg-cyan-500 text-white py-2 px-4 rounded hover:bg-cyan-600 cursor-pointer">Login</button>
        </form>
    </div>
</body>
</html>