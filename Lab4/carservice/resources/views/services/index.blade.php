<div>
    <h1>Services</h1>
    <a href="{{ route('services.create') }}">Add Service</a>

    @if($services->isEmpty())
        <p>No Services found.</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>Mechanic Name</th>
                <th>Client Name</th>
                <th>Make and model of car</th>
                <th>License plate</th>
                <th>Description</th>
                <th>Price</th>
                <th>Date of arrival</th>
                <th>Date of discharge</th>
                <th>Actions</th>
                <th>Number of services: {{ $totalServices }}</th>
                <th>Money made: {{ $totalMoney }} euro</th>

            </tr>
            </thead>
            <tbody>
            @foreach ($services as $service)
                <tr>
                    <td>{{ $service->mechanic_name }}</td>
                    <td>{{ $service->client_name }}</td>
                    <td>{{ $service->car_model }}</td>
                    <td>{{ $service->license_plate }}</td>
                    <td>{{ $service->description }}</td>
                    <td>{{ $service->price }}</td>
                    <td>{{ $service->start_date }}</td>
                    <td>{{ $service->end_date }}</td>


                    <td>
                        <a href="{{ route('services.edit', $service->id) }}">Update</a>
                        <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this service?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
