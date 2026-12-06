<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>

    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <link rel="stylesheet" href="http://localhost:5173/src/style.css">
</head>

<!-- Centered page -->
<body class="min-h-screen flex items-center justify-between flex-col">

    <!-- Card -->
    <div class="max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-md">Hi</div>

    <!-- Button -->
    <button class="rounded bg-blue-600 px-4 py-2 text-white font-medium hover:bg-blue-700 cursor-pointer">Click me</button>

    <!-- Container -->
    <div class="mx-auto max-w-4xl px-4">Good</div>

    <div class="flex">
        <h1 class="mx-auto">Hello</h1>
    </div>

    <div class="mx-auto flex max-w-sm items-center gap-x-4 rounded-xl bg-white p-6 shadow-lg outline outline-black/5 dark:bg-slate-800 dark:shadow-none dark:-outline-offset-1 dark:outline-white/10">
        <img class="size-12 shrink-0" src="./src/assets/chat-icon.svg" alt="ChitChat Logo" />
        <div>
            <div class="text-xl font-medium text-black dark:text-white">ChitChat</div>
            <p class="text-gray-500 dark:text-gray-400">You have a new message!</p>
        </div>
    </div>

</body>

</html>