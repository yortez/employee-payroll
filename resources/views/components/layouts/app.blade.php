<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Payroll</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gray-100">
    <main class="container mx-auto py-auto">
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
