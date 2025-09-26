<thead>
    <tr>
        <th>Name</th>
        <th>Dob</th>
        <th>Email</th>
        <th>Country</th>
        <th>State</th>
        <th>City</th>
        <th>Img</th>

        <th>Action</th>
    </tr>

</thead>
<tbody>
    @foreach ($consumer as $consumers)
        <tr>
            <td>{{ $consumers->name }}</td>
            <td>{{ $consumers->dob }}</td>
            <td>{{ $consumers->email }}</td>
            <td>{{ $consumers->country_id }}</td>
            <td>{{ $consumers->states->state_name ?? '' }}</td>
            <td>{{ $consumers->cities->city_name ?? '' }}</td>
            <td><img src="{{ url('consumers_images/' . $consumers->image) }}" alt="consumers">
            </td>
            <td>
                <a href="{{ route('consumergallary-view', ['id' => $consumers->id]) }}">
                    <i class="fa fa-eye"></i>
                </a>
                <a href="{{ route('consumers-edit', ['id' => $consumers->id]) }}">
                    <i class="fa fa-edit"></i>
                </a>
                <a href="{{ route('delete-consumers', ['id' => $consumers->id]) }}"
                    onclick="return confirm('Are you sure')">
                    <i class="fa fa-trash-o"></i>
                </a>


                @if ($consumers->status == 'Y')
                    <a href="{{ route('update-consumers-status', ['id' => $consumers->id, 'status' => 'N']) }}">
                        <i class="fa fa-toggle-on "></i>
                    </a>
                @else
                    <a href="{{ route('update-consumers-status', ['id' => $consumers->id, 'status' => 'Y']) }}">
                        <i class="fa fa-toggle-off "></i>
                    </a>
                @endif

            </td>
        </tr>
    @endforeach
</tbody>
