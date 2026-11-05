
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
    @include('home.css')

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="main-layout">

    <div class="loader_bg">
        <div class="loader">
            <img src="{{ asset('images/loading.gif') }}" alt="Loading">
        </div>
    </div>

    <header>
        @include('home.header')
    </header>

    @include('home.slider')
    @include('home.about')
    @include('home.room')
    @include('home.gallery')
    @include('home.blog')
    @include('home.contact')
    @include('home.footer')

    <script>
        $(window).scroll(function () {
            sessionStorage.scrollTop = $(this).scrollTop();
        });

        $(document).ready(function () {
            if (sessionStorage.scrollTop !== undefined) {
                $(window).scrollTop(sessionStorage.scrollTop);
            }
        });
    </script>

</body>
</html>
