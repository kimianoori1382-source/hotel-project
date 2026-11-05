<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
    @include('admin.css')
</head>

<body>
    <div class="d-flex align-items-stretch">

        @include('admin.sidebar')

        <div class="page-content">
            @include('admin.header')

            @include('admin.body')

            @include('admin.footer')
        </div>

    </div>
</body>

</html>