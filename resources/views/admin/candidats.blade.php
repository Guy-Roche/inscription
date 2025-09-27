@extends('layouts_admin.master')
@section('title')
    Admin | Candidatures
@endsection

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">

                    <h4 class="page-title">Liste des Candidats</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->


        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row justify-content-between mb-2">
                            <div class="col-auto">
                                    <a href="{{ route('admin.exportcandidats') }}"
                                        class="btn btn-blue waves-effect waves-light mb-2 me-2"><i
                                            class=" fas fa-file-csv me-1"></i> Exporter Candidats</a>
                            </div>
                            <div class="text-md-end">
                                <form id="viderForm" action="{{ route('admin.destroycandidats') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button id="viderBtn" class="btn btn-danger waves-effect waves-light mb-2 me-2"
                                        type="button">
                                        <i class="fe-trash me-1"></i> Vider Table candidats
                                    </button>
                                </form>


                            </div>

                        </div>

                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Photo</th>
                                        <th>Nom & Prénoms</th>
                                        <th>Téléphone</th>
                                        <th>Email</th>
                                        <th>Nationalité</th>
                                        <th>Rélevé Bac</th>
                                        <th style="width: 82px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($candidats as $candidat)
                                        <tr>
                                            <td>
                                                {{ $compteur++ }}
                                            </td>
                                            <td class="table-user">
                                                <img src="{{ $candidat->photo_candidat ? asset('images/candidats/photos/' . $candidat->photo_candidat) : asset('images/candidats/photos/no_image.jpg') }}"
                                                    alt="table-user" class="me-2 rounded-circle">
                                            </td>
                                            <td>
                                                {{ $candidat->nom }} {{ $candidat->prenoms }}
                                            </td>
                                            <td>
                                                {{ $candidat->phone_candidat }}
                                            </td>
                                            <td>
                                                {{ $candidat->email_candidat }}
                                            </td>
                                            <td>
                                                {{ $candidat->nationalite }}
                                            </td>
                                            <td>
                                                @if ($candidat->releve_bac)
                                                    <a href="#" class="action-icon text-danger"> <i
                                                            class=" far fa-file-pdf"></i></a>
                                                @else
                                                    <a href="#" class="action-icon text-light"> <i
                                                            class=" far fa-file-pdf"></i></a>
                                                @endif

                                            </td>
                                            <td>
                                                <a href="{{ route('admin.editcandidature', [$candidat->id]) }}"
                                                    class="action-icon text-blue"> <i class="far fa-edit"></i></a>
                                                <a href="{{ route('admin.fichecandidat', [$candidat->id]) }}"
                                                    class="action-icon text-blue"> <i class=" far fa-eye"></i></a>
                                                <button type="button" class="action-icon text-danger delete-btn"
                                                    data-url="{{ url('deletecandidat/' . $candidat->id) }}"
                                                    title="Supprimer" style="border: none; background: none;">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end my-2">
                            {{ $candidats->onEachSide(1)->links('pagination.rounded') }}
                        </div>


                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col -->


        </div>
        <!-- end row -->

    </div> <!-- container -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('viderBtn').addEventListener('click', function(e) {
            Swal.fire({
                title: 'Confirmer la suppression',
                text: "⚠️ Cette action est irréversible. Continuer ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, vider',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('viderForm').submit();
                }
            });
        });
    </script>
@endsection
