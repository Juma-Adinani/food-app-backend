<div class="modal fade" id="updateWorkerModal{{ $user->id }}" tabindex="-1" aria-labelledby="updateWorkerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateWorkerModalLabel">Add Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('owner.workers.update') }}" method="post">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    <div class="form-group row">
                        <div class="col-md-4 mb-3">
                            <label for="firstname" class="form-label">First name</label>
                            <input type="text" value="{{ $user->first_name }}" name="firstname" id="firstname"
                                class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="middlename" class="form-label">Middle name</label>
                            <input type="text" value="{{ $user->middle_name }}" name="middlename" id="middlename"
                                class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="lastname" class="form-label">Last name</label>
                            <input type="text" value="{{ $user->last_name }}" name="lastname" id="lastname"
                                class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" value="{{ $user->email }}" name="email" id="email"
                                class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone number</label>
                            <input type="text" value="{{ $user->phone }}" name="phone" id="phone"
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
