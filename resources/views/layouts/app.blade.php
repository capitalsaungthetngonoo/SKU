<!DOCTYPE html>
<html>

<head>
    <title>Item Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    {{-- Navbar --}}
    <x-navbar />

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-2">
                <x-sidebar />
            </div>

            {{-- Main Content --}}
            <div class="col-10">
                @yield('content')
            </div>

        </div>
    </div>

</body>

</html>