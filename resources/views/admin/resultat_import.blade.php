@extends('layouts_admin.master')
@section('title')
    Admin | Candidatures
@endsection

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Importer un fichier Candidats</h4>
                </div>
            </div>
        </div>

        <!-- CSV Upload -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                                                <!-- Feedback -->
                        @if ($invalidCount > 0)
                            <div class="alert alert-warning">
                                {{ $invalidCount }} ligne(s) ont été ignorées car elles ne correspondaient pas au format
                                attendu.
                            </div>
                        @endif

                        @if ($validCount === 0)
                            <div class="alert alert-danger">
                                Aucun enregistrement valide trouvé dans le fichier CSV.
                            </div>
                        @endif

                        <!-- Résumé + Tableau -->
                        @if (!empty($data))
                            <div class="text-muted mb-2">
                                Page {{ $data->currentPage() }} sur {{ $data->lastPage() }} — {{ $data->total() }}
                                enregistrements
                            </div>

                        <div class="row justify-content-between mb-2">
                            <div class="text-md-end">
                                <a href="{{ route('admin.importcandidats') }}"
                                    class="btn btn-blue waves-effect waves-light mb-2 me-2">
                                    <i class=" fas fa-fast-backward me-1"></i>Retour
                                </a>
                                <form action="{{ route('admin.savedatas') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-blue waves-effect waves-light mb-2 me-2">
                                        <i class="fas fa-save me-1"></i> Valider Données
                                    </button>

                                    
                            <div class="table-responsive mt-3">
                                <table class="table table-centered table-hover table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            @foreach (array_keys($data->items()[0] ?? []) as $col)
                                                <th>{{ $col }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($data->items() as $row)
                                            <tr>
                                                @foreach ($row as $value)
                                                    <td>{{ $value }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-end my-2">
                                {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </div>
                                </form>

                            </div>
                        </div>

                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
