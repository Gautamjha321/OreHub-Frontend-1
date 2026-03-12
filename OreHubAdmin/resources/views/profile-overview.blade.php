<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />

    <!-- Assuming header includes necessary CSS (e.g., Bootstrap) -->
    @include('include.header')

    <title>Profile Overview | Ore Hub Admin</title>
</head>

<body>
    <main id="main-wrapper" class="main-wrapper">
        <!-- Header nav bar -->
        @include('include.headernav')
        <!-- Sidebar -->
        @include('include.sidenav')

        <!-- Page content -->
        <div id="app-content">
            <!-- Container fluid -->
            <div class="app-content-area">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                            <!-- Background -->
                            <div class="pt-20 rounded-top"
                                style="background: url({{ url('/') }}/assets/images/background/profile-cover.jpg) no-repeat; background-size: cover;">
                            </div>
                            <div class="card rounded-bottom rounded-0 smooth-shadow-sm mb-5">
                                <div class="d-flex align-items-center justify-content-between pt-4 pb-6 px-4">
                                    <div class="d-flex align-items-center">
                                        <!-- Avatar -->
                                        <div
                                            class="avatar-xxl avatar-indicators avatar-online me-2 position-relative d-flex justify-content-end align-items-end mt-n10">
                                            <img src="{{ url('/') }}/assets/images/avatar/avatar-11.jpg"
                                                class="avatar-xxl rounded-circle border border-2" alt="Image">
                                            <a href="#!" class="position-absolute top-0 right-0 me-2">
                                                <img src="https://dashui.codescandy.com/dashuipro/assets/images/svg/checked-mark.svg"
                                                    alt="Image" class="icon-sm">
                                            </a>
                                        </div>
                                        <!-- Text -->
                                        <div class="lh-1">
                                            <h2 class="mb-0">Jitu Chauhan</h2>
                                            <p class="mb-0 d-block">@imjituchauhan</p>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="#!" id="edit-profile-btn"
                                            class="btn btn-outline-primary d-none d-md-block">Edit Profile</a>
                                    </div>
                                </div>
                                <!-- Nav -->
                                <ul class="nav nav-lt-tab px-4" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#!">Overview</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Content -->
                    <div>
                        <!-- About Me Section -->
                        <div id="about-section" class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-5">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h4 class="mb-0">About Me</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6 mb-5">
                                                <h5 class="text-uppercase">Role</h5>
                                                <p class="mb-0">{{ @strtoupper($role) }}</p>
                                            </div>
                                            <div class="col-6 mb-5">
                                                <h5 class="text-uppercase">Phone</h5>
                                                <p class="mb-0">{{ $LoginUserData->phone_number }}</p>
                                            </div>
                                            <div class="col-6">
                                                <h5 class="text-uppercase">Email</h5>
                                                <p class="mb-0">Dashui@gmail.com</p>
                                            </div>
                                            <div class="col-6">
                                                <h5 class="text-uppercase">Location</h5>
                                                <p class="mb-0">Ahmedabad, India</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- General Settings Section (Hidden by Default) -->
                        <div id="settings-section" class="row" style="display: none;">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-6">
                                            <h4 class="mb-1">General Settings</h4>
                                        </div>
                                        <div class="row align-items-center mb-8">
                                            <div class="col-md-3 mb-3 mb-md-0">
                                                <h5 class="mb-0">Avatar</h5>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="d-flex align-items-center mb-4">
                                                    <div>
                                                        <img class="image avatar avatar-lg rounded-circle"
                                                            src="../assets/images/avatar/avatar-11.jpg" alt="Image">
                                                    </div>
                                                    <div class="file-upload btn btn-outline-white ms-4">
                                                        <input type="file" class="file-input opacity-0">Upload Photo
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-8">
                                            <div class="col-md-3 mb-3 mb-md-0">
                                                <h5 class="mb-0">Cover photo</h5>
                                            </div>
                                            <div class="col-md-9">
                                                <form action="#" class="dropzone mb-3 border-dashed">
                                                    <div class="fallback">
                                                        <input name="file" type="file" multiple>
                                                    </div>
                                                </form>
                                                <button type="submit" class="btn btn-outline-white">Change</button>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="mb-6">
                                                <h4 class="mb-1">Basic Information</h4>
                                            </div>
                                            <form>
                                                <div class="mb-3 row">
                                                    <label for="fullName"
                                                        class="col-sm-4 col-form-label form-label">Full name</label>
                                                    <div class="col-sm-4 mb-3 mb-lg-0">
                                                        <input type="text" class="form-control"
                                                            placeholder="First name" id="fullName" required>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <input type="text" class="form-control"
                                                            placeholder="Last name" id="lastName" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="email"
                                                        class="col-sm-4 col-form-label form-label">Email</label>
                                                    <div class="col-md-8 col-12">
                                                        <input type="email" class="form-control"
                                                            placeholder="Email" id="email" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="phone"
                                                        class="col-sm-4 col-form-label form-label">Phone <span
                                                            class="text-muted">(Optional)</span></label>
                                                    <div class="col-md-8 col-12">
                                                        <input type="text" class="form-control"
                                                            placeholder="Phone" id="phone" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="location"
                                                        class="col-sm-4 col-form-label form-label">Location</label>
                                                    <div class="col-md-8 col-12">
                                                        <select class="form-select" id="location">
                                                            <option selected>Select Country</option>
                                                            <option value="1">India</option>
                                                            <option value="2">UK</option>
                                                            <option value="3">USA</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="addressLine"
                                                        class="col-sm-4 col-form-label form-label">Address line
                                                        1</label>
                                                    <div class="col-md-8 col-12">
                                                        <input type="text" class="form-control"
                                                            placeholder="Placeholder" id="addressLine" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="addressLineTwo"
                                                        class="col-sm-4 col-form-label form-label">Address line
                                                        2</label>
                                                    <div class="col-md-8 col-12">
                                                        <input type="text" class="form-control"
                                                            placeholder="Placeholder" id="addressLineTwo" required>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center">
                                                    <label for="zipcode"
                                                        class="col-sm-4 col-form-label form-label">Zip code <i
                                                            data-feather="info" class="me-2 icon-xs"></i></label>
                                                    <div class="col-md-8 col-12">
                                                        <input type="text" class="form-control"
                                                            placeholder="Placeholder" id="zipcode" required>
                                                    </div>
                                                    <div class="offset-md-4 col-md-8 mt-4">
                                                        <button type="submit" class="btn btn-primary">Save
                                                            Changes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- JavaScript for toggling sections and button text -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editProfileBtn = document.getElementById('edit-profile-btn');
            const aboutSection = document.getElementById('about-section');
            const settingsSection = document.getElementById('settings-section');

            editProfileBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // Toggle section visibility
                if (settingsSection.style.display === 'none') {
                    aboutSection.style.display = 'none';
                    settingsSection.style.display = 'block';
                    editProfileBtn.textContent = 'Cancel';
                } else {
                    aboutSection.style.display = 'block';
                    settingsSection.style.display = 'none';
                    editProfileBtn.textContent = 'Edit Profile';
                }
            });
        });
    </script>

    @include('include.footer')
</body>

</html>
