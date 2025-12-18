<h1>Edit Services</h1>

<form action="{{ route('services.update', $service->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="mechanic_name">Mechanic Name:</label><br>
    <input type="text" id="mechanic_name" name="mechanic_name" value="{{ $service->mechanic_name }}" required><br><br>

    <label for="client_name">Client Name:</label><br>
    <input type="text" id="client_name" name="client_name" value="{{ $service->client_name }}" required><br><br>

    <label for="car_model">Car Model:</label><br>
    <input type="text" id="car_model" name="car_model" value="{{ $service->car_model }}" required><br><br>

    <label for="license_plate">License Plate:</label><br>
    <input type="text" id="license_plate" name="license_plate" value="{{ $service->license_plate }}" required><br><br>

    <label for="description">Description:</label><br>
    <input type="text" id="description" name="description" value="{{ $service->description }}" required><br><br>

    <label for="price">Price:</label><br>
    <input type="number" id="price" name="price" min="1" value="{{ $service->price }}" required><br><br>

    <label for="start_date">Start date:</label><br>
    <input type="date" id="start_date" name="start_date" value="{{ $service->start_date }}" required><br><br>

    <label for="end_date">End date:</label><br>
    <input type="date" id="end_date" name="end_date" value="{{ $service->end_date }}" required><br><br>

    <button type="submit">Update Service</button>

</form>
