@extends('layouts_admin.master')
@section('title')
    Admin Dashboard
@endsection
@section('content')
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <form class="d-flex align-items-center mb-3">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control border-0" id="dash-daterange">
                                                <span class="input-group-text bg-blue border-blue text-white">
                                                    <i class="mdi mdi-calendar-range"></i>
                                                </span>
                                            </div>
                                            <a href="javascript: void(0);" class="btn btn-blue btn-sm ms-2">
                                                <i class="mdi mdi-autorenew"></i>
                                            </a>
                                            <a href="javascript: void(0);" class="btn btn-blue btn-sm ms-1">
                                                <i class="mdi mdi-filter-variant"></i>
                                            </a>
                                        </form>
                                    </div>
                                    <h4 class="page-title">Dashboard</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 

                        <div class="row">
                            <div class="col-md-6 col-xl-4">
                                <div class="widget-rounded-circle card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="avatar-lg rounded-circle bg-primary border-primary border shadow">
                                                    <i class="fe-users font-22 avatar-title text-white"></i>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$totalMasculins + $totalFeminins}}</span></h3>
                                                    <p class="text-muted mb-1 text-truncate">Nombre de Candidats</p>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div>
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-4">
                                <div class="widget-rounded-circle card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
<div class="avatar-lg rounded-circle bg-success border-success border shadow d-flex justify-content-center align-items-center">
    <i class="fa fa-female font-22 text-white"></i>
</div>

                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$totalFeminins}}</span></h3>
                                                    <p class="text-muted mb-1 text-truncate">Candidats Féminins</p>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div>
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->



                            <div class="col-md-6 col-xl-4">
                                <div class="widget-rounded-circle card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="avatar-lg rounded-circle bg-warning border-warning border shadow d-flex justify-content-center align-items-center">
                                                    <i class="fa fa-male font-22 text-white"></i>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$totalMasculins}}</span></h3>
                                                    <p class="text-muted mb-1 text-truncate">Candidats Masculins</p>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div>
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row-->

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
  

                                        <h4 class="header-title mb-3">Candidats Par Nationalité</h4>

                                        <div class="table-responsive">
                                            <table class="table table-borderless table-hover table-nowrap table-centered m-0">
    
                                                <thead class="table-light">
                                                    <tr>
                                                        <th colspan="1">N°</th>
                                                        <th>Nationalité</th>
                                                        <th>Nombre</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($parNationalite  as $item)
                                                        <tr>
                                                            <td>{{ $compteur++ }}
                                                            </td>
                                                            <td>
                                                                {{ $item->nationalite }}
                                                            </td>
                                                            <td>
                                                                {{ $item->total }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="header-title mb-3">Candidats Par Serie</h4>

                                        <div class="table-responsive">
                                            <table class="table table-borderless table-hover table-nowrap table-centered m-0">
    
                                                <thead class="table-light">
                                                    <tr>
                                                        <th >N°</th>
                                                        <th >Serie</th>
                                                        <th>Nombre</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $compteur = 1;
                                                    @endphp
                                                    @foreach ($parSerie  as $serie)
                                                        <tr>
                                                            <td>{{ $compteur++ }}
                                                            <td>
                                                                {{ $serie->serie_bac }}
                                                            </td>
                                                            <td>
                                                                {{ $serie->total }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    <div class="row">

                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="dropdown float-end">
                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Edit Report</a>
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Export Report</a>
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                            </div>
                                        </div>

                                        <h4 class="header-title mb-3">Top 10 des candidats</h4>

                                        <div class="table-responsive">
                                            <table class="table table-borderless table-hover table-nowrap table-centered m-0">
    
                                                <thead class="table-light">
                                                    <tr>
                                                        <th colspan="1">N°</th>
                                                        <th colspan="2">Profile</th>
                                                        <th>Nationalité</th>
                                                        <th>Date de naissance</th>
                                                        <th>Total de point BAC</th>
                                                        <th>Serie BAC</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $compteur = 1;
                                                    @endphp
                                                    @foreach ($candidats as $candidat)
                                                        <tr>
                                                            <td>{{ $compteur++ }}
                                                            </td>
                                                            <td style="width: 36px;">
                                                                <img src="{{$candidat->photo_candidat ? asset('images/candidats/photos/' . $candidat->photo_candidat) : asset('images/candidats/photos/no_image.jpg') }}" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                            </td>
                                                            <td>
                                                                <h5 class="m-0 fw-normal">{{ $candidat->nom}}</h5>
                                                                <p class="mb-0 text-muted"><small>{{$candidat->prenoms}}</small></p>
                                                            </td>
                                                            <td>
                                                                {{ $candidat->nationalite }}
                                                            </td>
                                                            <td>
                                                                {{ $candidat->date_naissance }}
                                                            </td>
                                                            <td>
                                                                {{ $candidat->total_points }}
                                                            </td>
                                                            <td>
                                                               {{ $candidat->serie_bac }}
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('admin.fichecandidat', [$candidat->id]) }}" class="action-icon text-blue"> <i class=" far fa-eye"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->

                        </div>

                    </div>


@endsection