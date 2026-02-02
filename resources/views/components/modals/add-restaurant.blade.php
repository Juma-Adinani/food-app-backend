<div class="modal fade" id="addRestaurantModal" tabindex="-1" aria-labelledby="addRestaurantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRestaurantModalLabel">Add Restaurant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.restaurants.add') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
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
