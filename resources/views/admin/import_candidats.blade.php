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

                    <h4 class="page-title">Importer un fichier Candidats</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->


        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <p class="sub-header">
<span class="text-danger">Veuillez importer un fichier CSV conforme au template contenant les informations des candidats.</span>
                        </p>
                        <div class="row justify-content-between mb-2">

                            <form class="row " action="{{ route('admin.processcsv') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="col-xl-8 col-md-8">
                                    <input type="file" id="example-fileinput" class="form-control" name="csv_file"
                                        required>
                                                                                    @error('csv_file')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                </div>
                                <div class="col-xl-4 col-md-4">
                                    <button type="submit" class="btn btn-blue waves-effect waves-light"><i
                                            class="fas fa-file-csv me-1"></i>Traitement Fichier</button>
                                </div>
                            </form>
                        </div>



                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col -->


        </div>
        <!-- end row -->

    </div> <!-- container -->

@endsection
