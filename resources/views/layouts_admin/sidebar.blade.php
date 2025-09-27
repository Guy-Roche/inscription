            <div class="left-side-menu">

                <div class="h-100" data-simplebar>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">

                        <ul id="side-menu">

                            <li class="menu-title">Navigation</li>
                
                            <li>
                                <a href="{{ route('admin.dashboard') }}" >
                                    <i class="mdi mdi-view-dashboard-outline"></i>
                                    <span> Dashboards </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.candidats') }}" >
                                    <i class="mdi mdi-account-multiple-outline"></i>
                                    <span> Candidatures </span>
                                </a>
                            </li>
                            @if (Auth::user()->role === 'admin')
                            <li>
                                <a href="#sidebarAuth" data-bs-toggle="collapse">
                                    <i class="mdi mdi-cellphone-link"></i>
                                    <span> Paramètres </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarAuth">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('admin.users') }}">Utilisateurs</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.importcandidats') }}">Import Candidats</a>
                                        </li>
                                        
                                        
                                    </ul>
                                </div>
                            </li>                                
                            @endif
                    </div>
                    <!-- End Sidebar -->


                </div>
                <!-- Sidebar -left -->

            </div>