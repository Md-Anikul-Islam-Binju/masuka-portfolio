@extends('admin.app')

@section('admin_content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Portfolio</a></li>
                        <li class="breadcrumb-item active">experience!</li>
                    </ol>
                </div>
                <h4 class="page-title">experience!</h4>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addNewModalId">Add
                        New</button>
                </div>
            </div>
            <div class="card-body">
                <table id="basic-datatable" class="table table-striped dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Organization Name</th>
                            <th>Designation</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($experiences as $key => $experienceData)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $experienceData->organization_name }}</td>
                                <td>{{ $experienceData->designation }}</td>
                                <td>{{ $experienceData->start_date }}</td>
                                <td>{{ $experienceData->end_date }}</td>
                                <td>{{ Str::limit($experienceData->details, 20) }}</td>
                                <td>{{ $experienceData->status == 'active' ? 'Active' : 'Inactive' }}</td>
                                <td style="width: 100px;">
                                    <div class="d-flex justify-content-end gap-1">

                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editNewModalId{{ $experienceData->id }}">Edit</button>

                                        <a href="{{ route('experience.delete', $experienceData->id) }}"class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#danger-header-modal{{ $experienceData->id }}">Delete</a>

                                    </div>
                                </td>
                                <!--Edit Modal -->
                                <div class="modal fade" id="editNewModalId{{ $experienceData->id }}"
                                    data-bs-backdrop="static" tabindex="-1" role="dialog"
                                    aria-labelledby="editNewModalLabel{{ $experienceData->id }}" aria-hidden="true">
                                    <div class="modal-dialog  modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title" id="addNewModalLabel{{ $experienceData->id }}">Edit
                                                </h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="post"
                                                    action="{{ route('experience.update', $experienceData->id) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Organization
                                                                    Name</label>
                                                                <input type="text"
                                                                    value="{{ $experienceData->organization_name }}"
                                                                    id="" name="organization_name"
                                                                    class="form-control"
                                                                    placeholder="Enter Organization Name " required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Designation</label>
                                                                <input type="text" id=""
                                                                    value="{{ $experienceData->designation }}"
                                                                    name="designation" class="form-control"
                                                                    placeholder="Enter Designation " required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Start Date</label>
                                                                <input type="date" id=""
                                                                    value="{{ $experienceData->start_date }}"
                                                                    name="start_date" class="form-control"
                                                                    placeholder="Enter Start Date " required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">End Date</label>
                                                                <input type="date" id=""
                                                                    value="{{ $experienceData->end_date }}" name="end_date"
                                                                    class="form-control" placeholder="Enter End Date "
                                                                    required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Details</label>
                                                                <textarea class="form-control" id="" name="details" rows="3" placeholder="Enter Details ">{{ $experienceData->details }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="example-select"
                                                                    class="form-label">Status</label>
                                                                <select name="status" class="form-select">
                                                                    <option value="active"
                                                                        {{ $experienceData->status === 'active' ? 'selected' : '' }}>
                                                                        Active</option>
                                                                    <option value="inactive"
                                                                        {{ $experienceData->status === 'inactive' ? 'selected' : '' }}>
                                                                        Inactive</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end">
                                                        <button class="btn btn-primary" type="submit">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Delete Modal -->
                                <div id="danger-header-modal{{ $experienceData->id }}" class="modal fade" tabindex="-1"
                                    role="dialog" aria-labelledby="danger-header-modalLabel{{ $experienceData->id }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger">
                                                <h4 class="modal-title"
                                                    id="danger-header-modalLabe{{ $experienceData->id }}l">Delete</h4>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h5 class="mt-0">Are You Went to Delete this ? </h5>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Close</button>
                                                <a href="{{ route('experience.delete', $experienceData->id) }}"
                                                    class="btn btn-danger">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--Add Modal -->
    <div class="modal fade" id="addNewModalId" data-bs-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="addNewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="addNewModalLabel">Add</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('experience.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Organization Name</label>
                                    <input type="text" id="" name="organization_name" class="form-control"
                                        placeholder="Enter Organization Name " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Designation</label>
                                    <input type="text" id="" name="designation" class="form-control"
                                        placeholder="Enter Designation " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Start Date</label>
                                    <input type="date" id="" name="start_date" class="form-control"
                                        placeholder="Enter Start Date " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">End Date</label>
                                    <input type="date" id="" name="end_date" class="form-control"
                                        placeholder="Enter End Date " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Details</label>
                                    <textarea class="form-control" id="" name="details" rows="3" placeholder="Enter Details "></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
