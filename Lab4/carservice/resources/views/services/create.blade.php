<h1>Create Service</h1>

<form action="{{ route('services.store') }}" method="POST">
    @csrf

    <label for="mechanic_name">Mechanic Name:</label><br>
    <input type="text" id="mechanic_name" name="mechanic_name" required><br><br>

    <label for="client_name">Client Name:</label><br>
    <input type="text" id="client_name" name="client_name" required><br><br>

    <label for="car_model">Car Model:</label><br>
    <input type="text" id="car_model" name="car_model" required><br><br>

    <label for="license_plate">License Plate:</label><br>
    <input type="text" id="license_plate" name="license_plate" required><br><br>

    <label for="description">Description:</label><br>
    <input type="text" id="description" name="description" required><br><br>

    <label for="price">Price:</label><br>
    <input type="number" id="price" name="price" min="1" required><br><br>

    <label for="start_date">Start date:</label><br>
    <input type="date" id="start_date" name="start_date" required><br><br>

    <label for="end_date">End date:</label><br>
    <input type="date" id="end_date" name="end_date" ><br><br>

    <button type="submit">Create Service</button>
</form>
