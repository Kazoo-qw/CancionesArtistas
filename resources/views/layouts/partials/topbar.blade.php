<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Botón que contrae/despliega el sidebar + nombre del proyecto -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" class="nav-link">{{ $appName }}</a>
        </li>
    </ul>

    <!-- Panel del usuario -->
    <ul class="navbar-nav ml-auto">
        {{-- El panel del usuario va dentro de un <li>: un <div> suelto no puede ser hijo de un <ul> --}}
        <li class="nav-item d-flex align-items-center">
            <div class="user-panel mt-2 pb-3 d-flex">
                <div class="image">
                    @php
                        $rutaFoto = 'uploads/users/' . Auth::user()->photo;
                    @endphp
                    @if (!empty(Auth::user()->photo) && file_exists(public_path($rutaFoto)))
                        <img class="img-circle elevation-2" src="{{ asset($rutaFoto) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <img class="img-circle elevation-2" src="{{ asset('backend/dist/img/user2-160x160.jpg') }}" alt="{{ Auth::user()->name }}">
                    @endif
                </div>
                <div class="info" style="color:#6c757d">
                    {{ Auth::user()->name }}
                </div>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               title="Log out" role="button">
                <i class="fas fa-power-off" style="font-size:24px; color:red"></i>
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none">
                @csrf
            </form>
        </li>
    </ul>
</nav>
