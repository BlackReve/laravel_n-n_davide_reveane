<x-layout>

    <header>
        <div class="container-fluid contacts pb-5">
            <div class="row justify-content-around align-items-center">
                <div class="col-12 py-5 justify-content-center align-items-center d-flex">
                    <h2 class="text-danger display-4 fw-bold">CONTATTI</h2>
                </div>
                <div
                    class="col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white mb-4">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-whatsapp"></i>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p>Scrivici su whatsapp</p>
                        </div>
                    </div>
                </div>
                <div
                    class="col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white mb-4">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-instagram"></i>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p>Seguici su instagram</p>
                        </div>
                    </div>
                </div>
                <div
                    class="col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white mb-4">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-discord"></i>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p>Unisciti al nostro server discord</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center align-items-center mt-5">
                <h2 class="text-danger display-4 text-center">...o scrivici una mail</h2>
                <div class="col-12 col-md-8 text-white">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('contattaci') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="user" class="form-label">Inserisci il tuo nome:</label>
                            <input type="text" class="form-control" id="user" name="user" value="{{ old('user') }}">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Inserisci la tua mail:</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Scrivi qui il tuo messaggio</label>
                            <textarea name="message" id="message" cols="30" rows="10" class="form-control">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Invia</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

</x-layout>
