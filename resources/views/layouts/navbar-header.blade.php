<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg">
    <div class="container-fluid">
        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            <li class="nav-item topbar-user dropdown hidden-caret">

                {{-- PROFILE --}}
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">

                    <div class="avatar-sm">
                        <x-avatar />
                    </div>

                    <span class="profile-username">
                        <span class="fw-bold">
                            {{ auth()->user()->nama_user }}
                        </span>
                    </span>
                </a>

                {{-- DROPDOWN --}}
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <li class="px-3 py-2 text-center">
                        <strong>{{ auth()->user()->nama_user }}</strong><br>
                        <small class="text-muted">{{ auth()->user()->roleRel?->nama ?? '-' }}
                        </small>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a href="{{ route('password.edit') }}" class="dropdown-item">
                            <i class="ti ti-lock me-2"></i>
                            Ubah Password
                        </a>
                    </li>

                    <li class="px-3 pt-2 pb-3">
                        {{-- DIRECT LOGOUT --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>

            </li>
        </ul>
    </div>
</nav>
