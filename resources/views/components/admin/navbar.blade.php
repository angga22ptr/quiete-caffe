<header class="navbar">

    <div class="navbar-left">

        <button type="button"
                class="icon-btn"
                id="sidebarToggle"
                aria-label="Buka atau tutup sidebar">

            <i class="fa-solid fa-bars"></i>

        </button>

        <h3>@yield('page-title', 'Dashboard')</h3>

    </div>

    <div class="navbar-right">

        <button type="button"
                class="icon-btn"
                id="themeToggle"
                aria-label="Ubah tema">

            <i class="fa-solid fa-moon" id="themeIcon"></i>

        </button>

        <div class="user-profile">

            <div class="avatar">

                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

            </div>

            <div class="user-info">

                <strong>{{ auth()->user()->name }}</strong>

                <small>Administrator</small>

            </div>

        </div>

    </div>

</header>