@foreach ($user_list as $data)
    <tr>
        <td class="pe-0">
            <div class="form-check">
                <input class="form-check-input customer-checkbox" type="checkbox" value="{{ $data->id }}"
                    id="contactCheckbox{{ $data->id }}">
                <label class="form-check-label" for="contactCheckbox{{ $data->id }}"></label>
            </div>
        </td>
        <td class="ps-1">
            <div class="d-flex align-items-center">
                <a href="#!">
                    <img src="{{ url('/') }}/images/logos/{{ !empty($data->profile_photo) && file_exists(public_path('images/logos/' . $data->profile_photo)) ? $data->profile_photo : 'defaultuser.png' }}"
                        alt="Image" class="avatar avatar-sm rounded-circle">
                </a>
                <div class="ms-2">
                    <h5 class="mb-0">
                        <a href="#!"
                            class="text-inherit">{{ trim("{$data->firstname} {$data->lastname}") ?: 'No Name' }}</a>
                    </h5>
                </div>
            </div>
        </td>
        <td>{{ $data->phone_number }}</td>
        <td>{{ $data->email }}</td>
        <td>{{ \Carbon\Carbon::parse($data->created_at)->format('m/d/Y') }}
        </td>
        <td>
            @if ($data->status == 1)
                <span class="badge badge-success-soft text-success">Active</span>
            @else
                <span class="badge badge-danger-soft text-danger">In
                    Active</span>
            @endif
        </td>
        <td>
            <a href="#!" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip delete-customer"
                data-id="{{ $data->id }}" data-template="trashOne">
                <i data-feather="trash-2" class="icon-xs"></i>
                <div id="trashOne" class="d-none">
                    <span>Delete</span>
                </div>
            </a>
        </td>
    </tr>
@endforeach
