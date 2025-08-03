<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/livecanvas-team/ninjabootstrap/dist/css/bootstrap.min.css"
        media="all">

</head>

<body class="" style="background: #FFF8F6">
    <section class="py-6">
        <div class="container min-vh-75 d-flex justify-content-center align-items-center" style="max-width:1920px">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="lc-block mb-4">
                        <div editable="rich">
                            <h1 class="fw-bold display-1" style="color: #FF5520">404</h1>
                        </div>
                    </div>
                    <div class="lc-block">
                        <div editable="rich" style="color: #5B5958">
                            <p class="h2">Sorry, we can’t find the page you’re looking for.</p>
                            <p class="lead">Click the button below to go back to the homepage</p>
                        </div>
                    </div>
                    <div class="lc-block mt-5">
                        <a class="back_button" href="{{ route('indexPage') }}" role="button"><svg
                                xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                                class="bi bi-arrow-bar-left" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M12.5 15a.5.5 0 0 1-.5-.5v-13a.5.5 0 0 1 1 0v13a.5.5 0 0 1-.5.5M10 8a.5.5 0 0 1-.5.5H3.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L3.707 7.5H9.5a.5.5 0 0 1 .5.5" />
                            </svg>Back to the, Homepage</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

</body>
<style>
    a:link {
        text-decoration: none
    }

    .back_button {
        background: transparent;
        font-size: 18px;
        color: #FF5520;
        padding: 13px;
        border-style: solid;
        border-width: 1px;
        border-color: #FF5520;
        border-radius: 10px;
        font-weight: 500;
        transition: 0.5s all;
    }

    .back_button:hover {
        background: #FF5520;
        color: #ffffff
    }
</style>

</html>
