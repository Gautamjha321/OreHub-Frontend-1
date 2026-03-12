<div class="header">
    <!-- navbar -->
    <div class="navbar-custom navbar navbar-expand-lg">
        <div class="container-fluid px-0">

            <a id="nav-toggle" href="#!" class="ms-auto ms-md-0 me-0 me-lg-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                    class="bi bi-text-indent-left text-muted" viewBox="0 0 16 16">
                    <path
                        d="M2 3.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm.646 2.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1 0 .708l-2 2a.5.5 0 0 1-.708-.708L4.293 8 2.646 6.354a.5.5 0 0 1 0-.708zM7 6.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z" />
                </svg>
            </a>

            <div class="d-none d-md-none d-lg-block">

            </div>
            <!--Navbar nav -->
            <ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
                <li>
                    <div class="dropdown">
                        <button class="btn btn-ghost btn-icon rounded-circle" type="button" aria-expanded="false"
                            data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
                            <i class="bi theme-icon-active"></i>
                            <span class="visually-hidden bs-theme-text">Toggle theme</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bs-theme-text">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="light" aria-pressed="false">
                                    <i class="bi theme-icon bi-sun-fill"></i>
                                    <span class="ms-2">Light</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="dark" aria-pressed="false">
                                    <i class="bi theme-icon bi-moon-stars-fill"></i>
                                    <span class="ms-2">Dark</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="dropdown stopevent ms-2">
                    <a class="btn btn-ghost btn-icon rounded-circle" href="#!" role="button"
                        id="dropdownNotification" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon-xs" data-feather="bell"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end"
                        aria-labelledby="dropdownNotification">
                        <div>
                            <div class="border-bottom px-3 pt-2 pb-3 d-flex justify-content-between align-items-center">
                                <p class="mb-0 text-dark fw-medium fs-4">Notifications</p>
                                <a href="#!" class="text-muted">
                                    <span>
                                        <i class="me-1 icon-xs" data-feather="settings"></i>
                                    </span>
                                </a>
                            </div>
                            <div data-simplebar style="height: 250px">
                                <!-- List group -->
                                <ul class="list-group list-group-flush notification-list-scroll">
                                    @foreach ($notifications as $nf)
                                        <!-- List group item -->
                                        <li class="list-group-item @if ($loop->index == 0) bg-light @endif">
                                            <a class="text-muted" href="#">
                                                <h5 class="mb-1">
                                                    {{ trim("{$nf->firstname} {$nf->lastname}") ?: 'No Name' }}
                                                </h5>
                                                </h5>
                                                <p class="mb-0">{{ $nf->message ?? 'No Message' }}</p>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="border-top px-3 py-2 text-center">
                                <a href="#!" class="text-inherit">View all Notifications</a>
                            </div>
                        </div>
                    </div>
                </li>
                <!-- List -->
                <li class="dropdown ms-2">
                    <a class="rounded-circle" href="#!" role="button" id="dropdownUser" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="avatar"
                                src="{{ url('/') }}/images/logos/{{ !empty($LoginUserData->profile_photo) && file_exists(public_path('images/logos/' . $LoginUserData->profile_photo)) ? $LoginUserData->profile_photo : 'defaultuser.png' }}"
                                class="rounded-circle" />
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <div class="px-4 pb-0 pt-2">
                            <div class="lh-1">
                                <h5 class="mb-1">
                                    {{ trim("{$LoginUserData->firstname} {$LoginUserData->lastname}") ?: 'No Name' }}
                                </h5>
                            </div>
                            <div class="dropdown-divider mt-3 mb-2"></div>
                        </div>

                        <ul class="list-unstyled">
                            <li>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ url('/') }}/profile-overview">
                                    <i class="me-2 icon-xxs dropdown-item-icon" data-feather="user"></i>
                                    Edit Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/') }}/sign-out">
                                    <i class="me-2 icon-xxs dropdown-item-icon" data-feather="power"></i>
                                    Sign Out
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- <style>
    .spinner-border,
    .spinner-grow {
        animation: var(--dashui-spinner-animation-speed) linear infinite var(--dashui-spinner-animation-name);
        border-radius: 50%;
        display: inline-block;
        height: 1rem;
        vertical-align: var(--dashui-spinner-vertical-align);
        width: 1rem;
    }
</style>

<div id="page-loader"
    class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-white"
    style="z-index: 1050;">
    <!-- Spinner Group -->
    <div class="d-flex flex-wrap gap-2">
        <div class="spinner-grow text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-secondary" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-success" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-danger" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-warning" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-info" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-light" role="status"><span class="visually-hidden">Loading...</span></div>
        <div class="spinner-grow text-dark" role="status"><span class="visually-hidden">Loading...</span></div>
    </div>
</div>

<script>
    // Function to hide and remove the loader
    function hideLoader() {
        const loader = document.getElementById("page-loader");
        if (loader) {
            loader.style.transition = "opacity 0.5s ease-out";
            loader.style.opacity = "0";
            loader.style.pointerEvents = "none";
            setTimeout(() => {
                loader.remove();
            }, 500); // Matches transition duration
        }
    }

    // Remove loader after page is fully loaded
    window.addEventListener('load', () => {
        hideLoader();
    });

    // Fallback: Remove loader after 5 seconds if page load is slow
    setTimeout(() => {
        hideLoader();
    }, 5000); // 5-second fallback
</script> --}}

<!-- PAGE LOADER (HTML + CSS + JS in one) -->
<div id="page-loader"
    class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-white"
    style="z-index: 1050;">
    <div class="loader"></div>
</div>

<style>
    /* Custom Loading Bar */
    .loader {
        width: 120px;
        height: 22px;
        border-radius: 20px;
        color: #514b82;
        border: 2px solid;
        position: relative;
    }

    .loader::before {
        content: "";
        position: absolute;
        margin: 2px;
        inset: 0 100% 0 0;
        border-radius: inherit;
        background: currentColor;
        animation: l6 2s infinite;
    }

    @keyframes l6 {
        100% {
            inset: 0;
        }
    }
</style>

<script>
    function hideLoader() {
        const loader = document.getElementById("page-loader");
        if (loader) {
            loader.style.transition = "opacity 0.5s ease-out";
            loader.style.opacity = "0";
            loader.style.pointerEvents = "none";
            setTimeout(() => {
                loader.remove();
            }, 500);
        }
    }

    window.addEventListener('load', hideLoader);
    setTimeout(hideLoader, 5000);
</script>
