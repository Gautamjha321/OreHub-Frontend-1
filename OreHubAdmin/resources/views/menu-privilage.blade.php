<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />

    @include('include.header')

    <title>Dashboard | Ore Hub Admin</title>
</head>

<body>
    <main id="main-wrapper" class="main-wrapper">
        <!-- Header nav bar -->
        @include('include.headernav')
        <!-- Sidebar -->
        @include('include.sidenav')

        <!-- page content -->
        <div class="main-wrapper--box">
            <div class="panel">
                <h2>Menu Privilege Management</h2>

                <div class="form-group">
                    <label for="userSelect">Select User</label>
                    <select id="userSelect">
                        <option value="">-- Select User --</option>
                        @foreach ($userData as $data)
                            <option value="{{ $data->id }}">{{ "{$data->firstname} {$data->lastname}" }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="table-wrapper">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tbody>
                            @foreach ($menusByParent[0] as $menu)
                                @php
                                    $submenus = $menusByParent[$menu->id] ?? collect();
                                @endphp

                                <!-- Parent Menu Row -->
                                <tr style="background-color: #e8f4fd;">
                                    <td style="font-weight: bold; padding: 10px;">{!! $menu->icon !!}{{ $menu->name }}</td>
                                    <td style="text-align:center;">
                                        <label class="toggle-switch">
                                            <input type="checkbox" data-menu="{{ $menu->id }}"
                                                class="parent-checkbox">
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                </tr>

                                <!-- Submenus -->
                                @foreach ($submenus->sortBy('order_id') as $submenu)
                                    <tr>
                                        <td style="padding-left: 30px;">- {{ $submenu->name }}</td>
                                        <td style="text-align:center;">
                                            <label class="toggle-switch">
                                                <input type="checkbox" data-menu="{{ $submenu->id }}"
                                                    data-parent="{{ $menu->id }}" class="submenu-checkbox" disabled>
                                                <span class="slider"></span>
                                            </label>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button class="save-button" id="saveBtn" disabled>Save Changes</button>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.parent-checkbox').on('change', function() {
                var parentId = $(this).data('menu');
                var isChecked = $(this).is(':checked');
                $('.submenu-checkbox[data-parent="' + parentId + '"]').prop('disabled', !isChecked);
                if (!isChecked) {
                    $('.submenu-checkbox[data-parent="' + parentId + '"]').prop('checked', false);
                }
                updateSaveButton();
            });

            $('.submenu-checkbox').on('change', updateSaveButton);

            function updateSaveButton() {
                var userId = $('#userSelect').val();
                var anyChecked = $('.toggle-switch input[type="checkbox"]:checked').length > 0;

                $('#saveBtn').prop('disabled', !userId || !anyChecked);
            }

            $('#userSelect').on('change', function() {
                var userId = $(this).val();

                $('.toggle-switch input[type="checkbox"]').prop('checked', false);
                $('.submenu-checkbox').prop('disabled', true);
                $('tr').removeClass('active-row');
                $('#saveBtn').prop('disabled', true);

                if (!userId) return;

                $.ajax({
                    url: '{{ url('/') }}/get-user-privileges',
                    method: 'POST',
                    data: {
                        user_id: userId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        if (Array.isArray(data)) {
                            // Check parents
                            data.forEach(function(menuId) {
                                var parentCheckbox = $('.parent-checkbox[data-menu="' +
                                    menuId + '"]');
                                if (parentCheckbox.length) {
                                    parentCheckbox.prop('checked', true);
                                    $('.submenu-checkbox[data-parent="' + menuId + '"]')
                                        .prop('disabled', false);
                                }
                            });
                            // Check submenus
                            data.forEach(function(menuId) {
                                var submenuCheckbox = $(
                                    '.submenu-checkbox[data-menu="' + menuId + '"]');
                                if (submenuCheckbox.length) {
                                    var parentId = submenuCheckbox.data('parent');
                                    if ($('.parent-checkbox[data-menu="' + parentId +
                                            '"]').is(':checked')) {
                                        submenuCheckbox.prop('checked', true);
                                    }
                                }
                            });
                            // Highlight rows
                            $('.toggle-switch input[type="checkbox"]:checked').closest('tr')
                                .addClass('active-row');
                        }
                        updateSaveButton();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alertify.error('Failed to load privileges.');
                        $('#saveBtn').prop('disabled', true);
                    }
                });
            });

            // Save privileges
            $('#saveBtn').on('click', function() {
                var userId = $('#userSelect').val();
                if (!userId) {
                    alertify.warning('Select a user first.');
                    return;
                }

                // Validate submenu selection
                var isValid = true;
                $('.parent-checkbox:checked').each(function() {
                    var parentId = $(this).data('menu');
                    var submenusChecked = $('.submenu-checkbox[data-parent="' + parentId +
                        '"]:checked').length;
                    if (submenusChecked === 0) {
                        isValid = false;
                        var menuName = $(this).closest('tr').find('td:first').text();

                        alertify.set('notifier', 'position', 'top-right');
                        alertify.set('notifier', 'classes', 'alert-error-custom');
                        alertify.warning('Please select at least one submenu for ' + menuName);

                        return false;
                    }
                });
                if (!isValid) return;

                // Collect selected menus
                var selectedMenus = [];
                $('.toggle-switch input[type="checkbox"]:checked').each(function() {
                    selectedMenus.push($(this).data('menu'));
                });

                $('#saveBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: '{{ url('/') }}/save-user-privileges',
                    method: 'POST',
                    data: {
                        user_id: userId,
                        menus: selectedMenus,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        alertify.set('notifier', 'position', 'top-right');
                        alertify.set('notifier', 'classes', 'alert-success-custom');
                        alertify.success(response.message || 'Privileges saved successfully!');

                        $('#saveBtn').prop('disabled', false).text('Save Changes');
                    },
                    error: function(xhr) {
                        alertify.error('Error saving privileges.');
                        $('#saveBtn').prop('disabled', false).text('Save Changes');
                    }
                });
            });
        });
    </script>

    @include('include.footer')
</body>

</html>
