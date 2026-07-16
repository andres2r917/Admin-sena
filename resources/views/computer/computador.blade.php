@extends('layouts.app')
@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-lg border-0 rounded-4">
                    <div style="background-color: limegreen" class="card-header text-center text-white" style="background-color:#00324D;">
                        <h3 class="mb-0">
                            <i class="fas fa-desktop me-2"></i>
                            Registro de Computador
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('computer.model') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Número
                                </label>
                                <input
                                    type="number"
                                    name="numero"
                                    class="form-control"
                                    placeholder="Ej. 1024">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Marca
                                </label>
                                <input
                                    type="text"
                                    name="marca"
                                    class="form-control"
                                    placeholder="Ej. Dell, Lenovo, HP">
                            </div>
                            <div class="d-grid">
                                <button style="background-color: limegreen" type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save me-2"></i>
                                    Enviar Formulario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection