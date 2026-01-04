@extends('admin.app')

@section('admin_content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Portfolio</a></li>
                        <li class="breadcrumb-item active">Service!</li>
                    </ol>
                </div>
                <h4 class="page-title">Service!</h4>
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
                            <th>Title</th>
                            <th>Details</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $key => $serviceData)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $serviceData->title}}</td>
                                <td>{{ Str::limit($serviceData->details, 20) }}</td>
                                <td> <img src="{{asset('images/service/'. $serviceData->image )}}" alt="Current Image" style="max-width: 50px;"></td>
                                <td>{{ $serviceData->status == 'active' ? 'Active' : 'Inactive' }}</td>
                                <td style="width: 100px;">
                                    <div class="d-flex justify-content-end gap-1">

                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editNewModalId{{ $serviceData->id }}">Edit</button>

                                        <a href="{{ route('service.delete', $serviceData->id) }}"class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#danger-header-modal{{ $serviceData->id }}">Delete</a>

                                    </div>
                                </td>
                                <!--Edit Modal -->
                                <div class="modal fade" id="editNewModalId{{ $serviceData->id }}"
                                    data-bs-backdrop="static" tabindex="-1" role="dialog"
                                    aria-labelledby="editNewModalLabel{{ $serviceData->id }}" aria-hidden="true">
                                    <div class="modal-dialog  modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title" id="addNewModalLabel{{ $serviceData->id }}">Edit
                                                </h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="post"
                                                    action="{{ route('service.update', $serviceData->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Title</label>
                                                                <input type="text"
                                                                    value="{{ $serviceData->title }}"
                                                                    id="" name="title"
                                                                    class="form-control" placeholder="Enter Title "
                                                                    required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Details</label>
                                                                <textarea
                                                                    id="" name="details" class="form-control"
                                                                    placeholder="Enter Details " required>{{ $serviceData->details }}</textarea>
                                                            </div>
                                                            
                                                        </div>

                                                        <div class="col-12">
                                                        <div class="mb-3">
                                                            <label for="example-fileinput" class="form-label">Image</label>
                                                            <input type="file" name="image" id="example-fileinput" class="form-control" >
                                                            @if ($serviceData->image != null)
                                                                <img src="{{asset('images/service/'. $serviceData->image )}}" alt="File or  Image" class="mt-2" style="max-width: 50px;">
                                                            @endif
                                                        </div>
                                                       </div>


                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="example-select"
                                                                    class="form-label">Status</label>
                                                                <select name="status" class="form-select">
                                                                    <option value="active"
                                                                        {{ $serviceData->status === 'active' ? 'selected' : '' }}>
                                                                        Active</option>
                                                                    <option value="inactive"
                                                                        {{ $serviceData->status === 'inactive' ? 'selected' : '' }}>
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
                                <div id="danger-header-modal{{ $serviceData->id }}" class="modal fade" tabindex="-1"
                                    role="dialog" aria-labelledby="danger-header-modalLabel{{ $serviceData->id }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger">
                                                <h4 class="modal-title"
                                                    id="danger-header-modalLabe{{ $serviceData->id }}l">Delete</h4>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h5 class="mt-0">Are You Went to Delete this ? </h5>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Close</button>
                                                <a href="{{ route('service.delete', $serviceData->id) }}"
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
                    <form method="post" action="{{ route('service.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Title</label>
                                    <input type="text" id="" name="title" class="form-control"
                                        placeholder="Enter Title " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Details</label>
                                     <textarea class="form-control" id="" name="details" rows="3" placeholder="Enter Details "></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="example-fileinput" class="form-label">Image</label>
                                    <input type="file" name="image" id="example-fileinput" class="form-control">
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
