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
                    <h4 class="page-title">Reinitialiser le mot de passe de {{ $user->username }}</h4>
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

                        <form id="demo-form" action="{{ route('admin.updatepassword', [$user->id]) }}" method="POST" data-parsley-validate=""
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="oldpassword" class="form-label">Ancien mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="oldpassword" id="oldpassword" class="form-control"
                                        placeholder="Entrez votre ancien mot de passe" required="" name="oldpassword">
                                    <div class="input-group-text" data-password="false">
                                        <span class="password-eye"></span>
                                    </div>
                                </div>
                                @error('oldpassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="newpassword" class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="newpassword" class="form-control"
                                        placeholder="Entrez votre nouveau mot de passe" required="" name="newpassword">
                                    <div class="input-group-text" data-password="false">
                                        <span class="password-eye"></span>
                                    </div>
                                </div>
                                @error('newpassword')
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
