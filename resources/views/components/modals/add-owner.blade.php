<!-- Add Owner Modal -->
<div class="modal fade" id="addOwnerModal" tabindex="-1" aria-labelledby="addOwnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addOwnerModalLabel">Add Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.owners.add') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <!-- Owner form fields -->
                        <div class="col-md-6 mb-3">
                            <label for="firstname" class="form-label">First name</label>
                            <input type="text" name="firstname" id="firstname" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="middlename" class="form-label">Middle name</label>
                            <input type="text" name="middlename" id="middlename" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lastname" class="form-label">Last name</label>
                            <input type="text" name="lastname" id="lastname" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" name="email" id="email" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone number</label>
                            <input type="text" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="restaurant" class="form-label">Restaurant</label>
                            <select name="restaurant" id="restaurantDropdown" class="form-select">
                                <option value="">Select restaurant ...</option>
                                <option value="not-in-list"><strong>Not In List</strong></option>
                                @foreach ($restaurants as $res)
                                    <option value="{{ $res->id }}">{{ $res->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">S A V E</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Restaurant Modal -->
<div class="modal fade" id="addRestaurantModal" tabindex="-1" aria-labelledby="addRestaurantModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRestaurantModalLabel">Add New Restaurant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addRestaurantForm" action="{{ route('admin.restaurants.add') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <!-- Restaurant form fields -->
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" placeholder="e.g my cafe" name="name" id="name"
                                class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" placeholder="e.g 202 Mzumbe, Morogoro" name="address" id="address"
                                class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" placeholder="e.g Uswazi chini, njia ya bwawani" name="location"
                                id="location" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">S A V E</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var restaurantDropdown = document.getElementById('restaurantDropdown');
        var addRestaurantModal = new bootstrap.Modal(document.getElementById('addRestaurantModal'));
        var addRestaurantForm = document.getElementById('addRestaurantForm');
        var newRestaurantNameInput = document.getElementById('name');
        var newRestaurantAddressInput = document.getElementById('address');
        var newRestaurantLocationInput = document.getElementById('location');

        restaurantDropdown.addEventListener('change', function() {
            if (restaurantDropdown.value === 'not-in-list') {
                addRestaurantModal.show();
            }
        });

        addRestaurantForm.addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(addRestaurantForm);

            console.log('Form data to be submitted:', formData);

            fetch(addRestaurantForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Server response:', data);
                    if (data.success) {
                        var newOption = new Option(data.restaurant.name, data.restaurant.id, true,
                            true);
                        restaurantDropdown.add(newOption);
                        restaurantDropdown.value = data.restaurant
                        .id; // Automatically select the new option
                        addRestaurantModal.hide();
                    } else {
                        // Handle error (e.g., display error message)
                        alert('Error adding restaurant');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error adding restaurant');
                });
        });

        addRestaurantModal._element.addEventListener('hidden.bs.modal', function() {
            restaurantDropdown.value = '';
            newRestaurantNameInput.value = '';
            newRestaurantAddressInput.value = '';
            newRestaurantLocationInput.value = '';
        });
    });
</script>
