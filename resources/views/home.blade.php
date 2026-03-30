<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>

<body>
    <div class="container">
        <div class="row">
            <header>
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <a class="navbar-brand" href="{{route("home")}}">Home</a>
                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarNav"
                        aria-controls="navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item active">
                                <a class="nav-link" href="{{route("prodotti")}}">Prodotti</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route("carrello")}}">Carrello</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route("preferiti")}}">Preferiti</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route("profilo")}}">Profilo</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>

            <h1>
                HELLO WORLD!
            </h1>
        </div>
    </div>

</body>

</html>