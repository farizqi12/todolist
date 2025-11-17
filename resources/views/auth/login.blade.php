<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Todo-App</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-slate-400 flex justify-center items-center min-h-screen">

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    <div class="bg-white w-full max-w-sm p-6 rounded-xl shadow-md">
        <h1 class="text-center font-bold text-3xl mb-2">Login Todo-List</h1>
        <p class="text-gray-600 text-center mb-6">Buat Catatanmu sekarang!</p>
        <form method="post" action="{{ route('login.post') }}">
            @csrf
            <label for="email" class="block mb-1 text-slate-500">email</label>
            <input type="email" id="email" name="email" required
                class="border-2 bg-white w-full border-slate-200 rounded-xl px-3 py-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400">

            <label for="password" class="block text-slate-500 mb-1"> password</label>
            <input type="password" id="password" name="password"
                class="w-full border-2 py-2 px-2 rounded-xl border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 mb-10">

            <button type="submit"
                class="w-full bg-blue-500 rounded-xl py-2 px-2 text-white hover:bg-blue-800 transition"> Login</button>
        </form>
    </div>

</body>

</html>
