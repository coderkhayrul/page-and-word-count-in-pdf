<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PDF Detector</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center mt-5">PDF Detector</h1>
                <p class="text-center">This is a simple PDF detection application.</p>
            </div>
            <div class="col-md-12 text-center mt-4">
                <p class="alert alert-info">Please upload a PDF file to analyze.</p>
            </div>
            <div class="col-md-12 text-center mt-4">
                <form action="{{ route('analyze.pdf') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="pdf" accept="application/pdf" accept="application/pdf">
                    <button type="submit">Analyze PDF</button>
                </form>
            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>
