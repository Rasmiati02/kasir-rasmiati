<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }}{{ isset($title) ? ' | ' . $title : '' }}</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css?v=3.2.0">

    @stack('styles')
</head>

<body>

    @yield('content')

    <script>
    window.onload = function () {

        let checkTable = setInterval(() => {

            let rows = document.querySelectorAll("tbody tr");

            if(rows.length > 0){
                clearInterval(checkTable);

                setTimeout(() => {
                    window.print();
                }, 500);
            }

        }, 300);

    }
    </script>

</body>

</html>
