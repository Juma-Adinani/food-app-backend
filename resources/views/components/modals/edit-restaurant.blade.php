<div class="modal fade" id="updateRestaurantModal{{ $restaurant->id }}" tabindex="-1"
    aria-labelledby="updateRestaurantModal{{ $restaurant->id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateRestaurantModal{{ $restaurant->id }}Label">Update Restaurant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.restaurants.update') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-12 mb-3">
                            <input type="hidden" name="id" value="{{ $restaurant->id }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label">Restaurant name</label>
                            <input type="text" value="{{ $restaurant->name }}" name="name" id="name"
                                class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Restaurant address</label>
                            <input type="text" name="address" value="{{ $restaurant->address }}" id="address"
                                class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="location" class="form-label">Restaurant location</label>
                            <input type="text" value="{{ $restaurant->location }}" name="location" id="location"
                                class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">U P D A T E</button>
                </div>
            </form>
        </div>
    </div>
</div>
