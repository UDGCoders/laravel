<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @props(['type' => 'info'])
</head>
<body>
    {{-- {{ $slot }} --}}
    <h1>About Page</h1>
    {{ $slot ?? 'No content provided' }}
</body>
</html>

