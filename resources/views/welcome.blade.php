<x-layout>

    <header>
        <div class="container-fluid header">
            @if (session()->has('emailSent'))
                <div class="alert alert-success">
                    {{session('emailSent')}}
                </div>
            @endif
            @if (session()->has('emailError'))
                <div class="alert alert-danger">
                    {{session('emailError')}}
                </div>
            @endif
            <div class="row h-100">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <h1 class="text-danger display-1 fw-bold">ANIMEBLOG</h1>
                        <a href="{{ route('articles.index') }}" class="btn btn-danger btn-lg mt-3">Scopri i nostri articoli</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

</x-layout>
