@extends('layouts_admin.master')
@section('title')
    Admin | Utilisateurs
@endsection

@section('content')
    <!-- Start Content-->
    <div class="container-fluid mb-4">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('admin.users') }}" class="btn btn-blue waves-effect waves-light mb-2 me-2"><i
                                class="fe-users me-1"></i> Utilisateurs</a>
                    </div>
                    <h4 class="page-title">Ajouter un utilisateur</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="sub-header">
                            <span class="text-danger">Les champs avec la mention (*) est obligatoire</span>
                        </p>

                        <form id="demo-form" action="{{ route('admin.saveuser') }}" method="POST" data-parsley-validate=""
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom & Prénoms<span class="text-danger">*</span>
                                    :</label>
                                <input type="text" class="form-control" name="name" id="name" required=""
                                    value="{{ old('name') }}">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Nom Utilisateur<span class="text-danger">*</span>
                                    :</label>
                                <input type="text" class="form-control" name="username" id="username" required=""
                                    value="{{ old('username') }}">
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span> :</label>
                                <input type="email" id="email" class="form-control" name="email"
                                    data-parsley-trigger="change" required="" value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control"
                                        placeholder="Entrez votre mot de passe" required="" name="password">
                                    <div class="input-group-text" data-password="false">
                                        <span class="password-eye"></span>
                                    </div>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password_confirmation" class="form-control"
                                        placeholder="Confirmez votre mot de passe" required="" name="password_confirmation">
                                    <div class="input-group-text" data-password="false">
                                        <span class="password-eye"></span>
                                    </div>
                                </div>
                                @error('password_confirmation')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Rôle <span class="text-danger">*</span> :</label>
                                <select id="role" class="form-control" name="role">
                                    <option value="">Sélectionner un rôle</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Utilisateur
                                    </option>
                                </select>
                                @error('role')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div>
                                <input type="submit" class="btn btn-blue" value="Valider">
                            </div>

                        </form>
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div>
        <!-- end row-->

    </div> <!-- container -->
    <!-- Validation init js-->
    <script src="{{ asset('libs/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('js/pages/form-validation.init.js') }}"></script>
@endsection
