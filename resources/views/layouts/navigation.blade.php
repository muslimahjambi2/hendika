    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2 rounded">
                ATAS
            </a>

            <!-- Tombol hamburger (muncul di mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="/">Home</a>
                    </li>

    @foreach ($menus as $menu)
		
    @php
        $children = $menu->where('parent_id', $menu->id);
    @endphp
	   @if ($children->count() > 0)

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white"
               href="#" data-bs-toggle="dropdown">
               {{ $menu->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-dark">
                {{-- ROW CHILDREN --}}
                @foreach ($menu->children as $child)
                    <li>
                        <a class="dropdown-item"
                           href="{{ $child->post ? url('/p/' . $child->post->post_slug) : $child->url }}">
                           {{ $child->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>

    {{-- PARENT WITHOUT CHILD --}}
	@else
        <li class="nav-item">
            <a class="nav-link text-white"
               href="{{ $menu->post ? url('/p/' . $menu->post->post_slug) : $menu->url }}">
               {{ $menu->name }}
            </a>
        </li>
    @endif

    @endforeach



                    @auth
					 <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarProfil"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Akun Saya
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarProfil">
                            <li><a class="dropdown-item" href="{{ url('/dashboard') }}">Edit Profil</a></li>
	                     	<form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
							class="dropdown-item" {{-- Tambahkan class di sini --}}
							onclick="event.preventDefault();
							this.closest('form').submit();">
							{{ __('Log Out') }}
							</x-dropdown-link>
							</form>
                           
                            
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('register') }}">Register</a>
                    </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>
	
	
