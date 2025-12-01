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
    <link href="https://cdn.fontcdn.ir/Font/Persian/Vazir/Vazir.css" rel="stylesheet">
    <link href="{{asset('layouts/admin/css/style.css')}} " rel="stylesheet">
    <link href="{{asset('layouts/Original/css/pagination.css')}} " rel="stylesheet">

</head>
<body>

    <livewire:admin.layouts.sidebar/>


    <div class="main" id="main">
        <header>




        </header>

        <div class="card" id="content">
        {{$slot}}
        </div>
    </div>


<script>


</script>
</body>
</html>
