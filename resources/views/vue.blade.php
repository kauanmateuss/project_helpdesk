<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Helpdesk</title>
        <meta name="account-name" content="{{ auth()->user()?->name }}">
        <meta name="departments" content="{{ json_encode(\App\Http\Requests\Auth\RegisterRequest::DEPARTMENTS) }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans text-slate-900 antialiased">
        <div id="app"></div>
    </body>
</html>
