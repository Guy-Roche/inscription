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
                    <h4 class="page-title">Modifier un utilisateur</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="sub-header">
                            <span class="text-danger">Les champs avec la mention (*) est obligatoire </span>
                        </p>

                        <form id="demo-form" action="{{ route('admin.updateuser', [$user->id]) }}" method="POST" data-parsley-validate=""
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom & Prénoms<span class="text-danger">*</span>
                                    :</label>
                                <input type="text" class="form-control" name="name" id="name" required=""
                                    value="{{ $user->name }}">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Nom Utilisateur<span class="text-danger">*</span>
                                    :</label>
                                <input type="text" class="form-control" name="username" id="username" required=""
                                    value="{{ $user->username }}">
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span> :</label>
                                <input type="email" id="email" class="form-control" name="email"
                                    data-parsley-trigger="change" required="" value="{{ $user->email }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3" {{Auth::user()->role == 'user' ? 'hidden' : ''}}>
                                <label for="role" class="form-label">Rôle <span class="text-danger">*</span> :</label>
                                <select id="role" class="form-control" name="role">
                                    <option value="">Sélectionner un rôle</option>
                                    <option value="admin" {{$user->role == 'admin' ? 'selected' : ''}}>Admin</option>
                                    <option value="user" {{$user->role == 'user' ? 'selected' : ''}}>Utilisateur</option>
                                </select>
                                @error('role')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                    <label for="example-fileinput" class="form-label">Charger la photo de profil <span class="text-danger">*</span> :</label><br>
                                            <input type="file" id="example-fileinput" class="form-control"
                                                name="photo" id="photo" accept="image/*">
                                            @error('photo')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                            </div>

                            <div class="row mb-3">
                                <label for="showImage" class="form-label">Aperçu de la photo de profil :</label>
                                <div class="col-sm-10">
                                    <img id="showImage" class="rounded avatar-lg" src="{{ $user->photo ? asset('images/users/' . $user->photo) : asset('images/users/no_image.jpg') }}" alt="Card image cap">
                                </div>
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
    <script type="text/javascript">
    
    $(document).ready(function(){
        $('#photo').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });

</script>
@endsection
