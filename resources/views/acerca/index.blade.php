<x-layout>
    <div class="container my-5" style="max-width: 90%; height: auto; box-shadow: 4px 8px rgba(0, 0, 0, 0.1);">
        <ul class="nav nav-underline" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="eduardo-tab" data-bs-toggle="tab" href="#container0" role="eduardo-tab"
                    aria-controls="eduardo" aria-selected="true">Eduardo</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="fatima-tab" data-bs-toggle="tab" href="#container1" role="tab"
                    aria-controls="fatima" aria-selected="false">Fátima</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="hannia-tab" data-bs-toggle="tab" href="#container2" role="tab"
                    aria-controls="hannia" aria-selected="false">Hannia</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="neyser-tab" data-bs-toggle="tab" href="#container3" role="tab"
                    aria-controls="neyser" aria-selected="false">Neyser</a>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- Container for Eduardo -->
            <div class="tab-pane fade show active" id="container0" role="tabpanel" aria-labelledby="eduardo-tab">
                <div class="container my-5 d-flex justify-content-center">
                    <div class="card mb-3" style="max-width: 600px; width: 100%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="row g-0">
                            <div class="col-4 col-md-4" style="padding: 10px;">
                                <img src="{{ asset('media/perfilArrO.webp') }}"
                                    class="rounded d-block mx-auto mt-3 img-fluid" alt="eduardo"
                                    style="max-height: 200px; width: 100%; height: auto;">
                            </div>
                            <div class="col-8 col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Eduardo Aguilar Reyes</h5>
                                    <p class="card-text">Este es el apartado creado por Eduardo Aguilar Reyes</p>
                                    <a href="/mensajes"><button type="button" class="btn btn-outline-primary">
                                            Mensajes
                                        </button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Container for Fátima -->
            <div class="tab-pane fade" id="container1" role="tabpanel" aria-labelledby="fatima-tab">
                <div class="container my-5 d-flex justify-content-center">
                    <div class="card mb-3" style="max-width: 600px; width: 100%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="row g-0">
                            <div class="col-4 col-md-4" style="padding: 10px;">
                                <img src="{{ asset('media/fatima.jpg') }}"
                                    class="rounded d-block mx-auto mt-3 img-fluid" alt="Hannia"
                                    style="max-height: 200px; width: 100%; height: auto;">
                            </div>
                            <div class="col-8 col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Fátima Marroquin Rentería</h5>
                                    <p class="card-text">Este es el apartado creado por Fátima Marroquin Rentería</p>
                                    <a href="/inmuebles"><button type="button" class="btn btn-outline-primary">
                                            Inmuebles
                                        </button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Container for Hannia -->
            <div class="tab-pane fade" id="container2" role="tabpanel" aria-labelledby="hannia-tab">
                <div class="container my-5 d-flex justify-content-center">
                    <div class="card mb-3" style="max-width: 600px; width: 100%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="row g-0">
                            <div class="col-4 col-md-4" style="padding: 10px;">
                                <img src="{{ asset('media/perfilArrO.webp') }}"
                                    class="rounded d-block mx-auto mt-3 img-fluid" alt="Hannia"
                                    style="max-height: 200px; width: 100%; height: auto;">
                            </div>
                            <div class="col-8 col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Hannia Lysset Gutiérrez López</h5>
                                    <p class="card-text">Este es el apartado creado por Hannia Lysset Gutiérrez López</p>
                                    <a href="/comentarios"><button type="button" class="btn btn-outline-primary">
                                            Comentarios
                                        </button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Container for Neyser -->
            <div class="tab-pane fade" id="container3" role="tabpanel" aria-labelledby="neyser-tab">
                <div class="container my-5 d-flex justify-content-center">
                    <div class="card mb-3" style="max-width: 600px; width: 100%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="row g-0">
                            <div class="col-4 col-md-4" style="padding: 10px;">
                                <img src="{{ asset('media/neyser.jpg') }}" class="rounded d-block mx-auto mt-3 img-fluid"
                                    alt="Hannia" style="max-height: 200px; width: 100%; height: auto;">
                            </div>
                            <div class="col-8 col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Neyser Manuel Estrada Perez</h5>
                                    <p class="card-text">Este es el apartado creado por Neyser Manuel Estrada Perez</p>
                                    <a href="/registro"><button type="button" class="btn btn-outline-primary">
                                        Registro
                                    </button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @section('js')
        <script>
            new DataTable('#myTable');

            function execute(url) {
                window.location.href = url;
            }
        </script>
    @endsection
</x-layout>
