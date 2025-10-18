<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Laravel Demo')</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; background: #f9fafb; }
        .container { max-width: 960px; margin: 24px auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.nav')
    <div class="container">
        @if(session('success'))
            <div style="padding:10px;background:#ECFDF5;color:#065F46;border-radius:8px;margin-bottom:10px;">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
