<html>
    <head>
        <meta charset="UTF-8">
        <title>Home</title>
        <link rel="stylesheet" type="text/css" href="{{ asset('css/home.css') }}">   
        <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}" integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS" crossorigin="anonymous"></script>

    </head>
    <body >
        <div class="container">
                <div class="slider">
                    <img src="{{ asset('image/book.jpg') }}" class="image" alt="img">
                </div>
                <div class="header">
                    <div class="txt">
                        <h1>WELCOME</h1>
                        <H3>perpustakaan online</H3>
                        <div>
                        <a href="/buku" class="daftarbuku">Daftar buku</a>
                        <a href="/admin" class="peminjaman">Admin</a>
                        <a href="/Pengadaan" class="daftarbuku">Pengadaan</a>
                        </div>
                    </div>
                </div>
        </div>
    </body>
</html>