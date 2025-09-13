<header class="bg-primary text-white text-center py-5">
    <div class="container">
        @stack("mycss")
        <h1>@yield('page_title', 'Welcome to Laravel')</h1>
        <p class="lead">@yield('page_subtitle', 'Your subtitle goes here')</p>
    </div>
</header>
