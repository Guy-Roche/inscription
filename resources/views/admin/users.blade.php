@extends('layouts_admin.master')
@section('title')
    Admin | Utilisateurs
@endsection

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">

                    </div>
                    <h4 class="page-title">Liste des utilisateurs</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row justify-content-between mb-2">
                            <div class="col-auto">
                                <form class="search-bar position-relative mb-sm-0 mb-2">
                                    <input type="text" class="form-control" placeholder="Search...">
                                    <span class="mdi mdi-magnify"></span>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <div class="text-md-end">
                                    <a href="{{ route('admin.adduser') }}"
                                        class="btn btn-blue waves-effect waves-light mb-2 me-2"><i
                                            class="fe-user-plus me-1"></i> Ajouter Utilisateur</a>
                                </div>
                            </div><!-- end col-->
                        </div>

                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap table-borderless table-hover mb-0">
                                <thead class="table-light">
                                    <tr>

                                        <th>N°</th>
                                        <th>Photo</th>
                                        <th>Nom & Prénoms</th>
                                        <th>Login</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <th>Statut</th>
                                        <th>Date de création</th>
                                        <th style="width: 82px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>

                                            <td>
                                                {{ $compteur++ }}
                                            </td>
                                            <td class="table-user">
                                                <img src="{{ $user->photo ? asset('images/users/' . $user->photo) : asset('images/users/no_image.jpg') }}"
                                                    alt="table-user" class="me-2 rounded-circle">
                                            </td>
                                            <td>
                                                {{ $user->name }}
                                            </td>
                                            <td>
                                                {{ $user->username }}
                                            </td>
                                            <td>
                                                {{ $user->email }}
                                            </td>
                                            <td>
                                                {{ $user->role }}
                                            </td>
                                            <td>

                                                @if ($user->statut == 1)
                                                    <a href="{{ route('admin.lockuser', [$user->id]) }}"
                                                        class="btn btn-success btn-xs waves-effect waves-light">
                                                        <i class="fas fa-lock-open"></i> Activé</a>
                                                @else
                                                    <a href="{{ route('admin.unlockuser', [$user->id]) }}"
                                                        class="btn btn-danger btn-xs waves-effect waves-light">
                                                        <i class="fas fa-lock"></i> Désactivé</a>
                                                @endif


                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ $user->created_at }}</span>
                                            </td>

                                            <td>
                                                <a href="{{ route('admin.edituser', [$user->id]) }}"
                                                    class="action-icon text-blue">
                                                    <i class="mdi mdi-square-edit-outline"></i></a>
                                                <a href="{{ route('admin.resetpassword', [$user->id]) }}"
                                                    class="action-icon text-warning"> <i class="mdi mdi-lock"></i></a>
                                                <button type="button" class="action-icon text-danger delete-btn"
                                                    data-url="{{ url('deleteuser/' . $user->id) }}" title="Supprimer"
                                                    style="border: none; background: none;">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>

                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end my-2">
                            {{ $users->onEachSide(1)->links('pagination.rounded') }}
                        </div>


                        {{-- <ul class="pagination pagination-rounded justify-content-end my-2">
                            <li class="page-item">
                                <a class="page-link" href="javascript: void(0);" aria-label="Previous">
                                    <span aria-hidden="true">«</span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="javascript: void(0);">1</a></li>
                            <li class="page-item"><a class="page-link" href="javascript: void(0);">2</a></li>
                            <li class="page-item"><a class="page-link" href="javascript: void(0);">3</a></li>
                            <li class="page-item"><a class="page-link" href="javascript: void(0);">4</a></li>
                            <li class="page-item"><a class="page-link" href="javascript: void(0);">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="javascript: void(0);" aria-label="Next">
                                    <span aria-hidden="true">»</span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </li>
                        </ul> --}}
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
@endsection
