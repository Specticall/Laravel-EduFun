<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Document</title>
        @include("layout.font")
        @include("layout.bootstrap")
        <link rel="stylesheet" href={{ asset("css/index.css") }}>
    </head>

    <body style="display: flex; flex-direction: column; min-height:100vh;">
        @include("layout.navbar")
        <main class="container-fluid section px-4" style="flex:1;">
            @yield("content")
        </main>
        <footer class="d-flex justify-content-center text-secondary">
            <p class="">

                @@EduFun | Web Programming | Joseph Christian Yusmita |
                2702295695
            </p>
        </footer>
    </body>

</html>
