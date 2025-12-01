<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'shoptest') }}</title>


    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}
    <style>
        * {
            font-family: 'Vazirmatn';
        }
    </style>
    <link href="{{asset('layouts/Original/css/pagination.css')}} " rel="stylesheet">
</head>


<body class="light-mode">
{{$slot}}
</body>
</html>
