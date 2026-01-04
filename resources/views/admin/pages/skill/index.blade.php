@extends('admin.app')

@section('admin_content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Portfolio</a></li>
                        <li class="breadcrumb-item active">Skill!</li>
                    </ol>
                </div>
                <h4 class="page-title">Skill!</h4>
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
                            <th>Name</th>
                            <th>Skill Performance</th>
                            <th>Color Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skills as $key => $skillData)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $skillData->name }}</td>
                                <td>{{ $skillData->skill_performance }}</td>
                                <td style="color: {{ $skillData->color_code }};">{{ $skillData->color_code }}</td>
                                <td>{{ $skillData->status == 'active' ? 'Active' : 'Inactive' }}</td>
                                <td style="width: 100px;">
                                    <div class="d-flex justify-content-end gap-1">

                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editNewModalId{{ $skillData->id }}">Edit</button>

                                        <a href="{{ route('skill.delete', $skillData->id) }}"class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#danger-header-modal{{ $skillData->id }}">Delete</a>

                                    </div>
                                </td>
                                <!--Edit Modal -->
                                <div class="modal fade" id="editNewModalId{{ $skillData->id }}" data-bs-backdrop="static"
                                    tabindex="-1" role="dialog" aria-labelledby="editNewModalLabel{{ $skillData->id }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog  modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title" id="addNewModalLabel{{ $skillData->id }}">Edit
                                                </h4>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="post" action="{{ route('skill.update', $skillData->id) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Name</label>
                                                                <input type="text" value="{{ $skillData->name }}"
                                                                    id="" name="name" class="form-control"
                                                                    placeholder="Enter Name " required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Details</label>
                                                                <select class="form-select" name="skill_performance"
                                                                    aria-label="Default select example">
                                                                    <option value="0%"
                                                                        {{ $skillData->skill_performance == '0%' ? 'selected' : '' }}>
                                                                        0%</option>
                                                                    <option value="25%"
                                                                        {{ $skillData->skill_performance == '25%' ? 'selected' : '' }}>
                                                                        25%</option>
                                                                    <option value="50%"
                                                                        {{ $skillData->skill_performance == '50%' ? 'selected' : '' }}>
                                                                        50%</option>
                                                                    <option value="75%"
                                                                        {{ $skillData->skill_performance == '75%' ? 'selected' : '' }}>
                                                                        75%</option>
                                                                    <option value="100%"
                                                                        {{ $skillData->skill_performance == '100%' ? 'selected' : '' }}>
                                                                        100%</option>
                                                                </select>
                                                            </div>

                                                        </div>

                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="example-fileinput"
                                                                    class="form-label">Color</label>
                                                                <input type="color" name="color_code"
                                                                    value="{{ $skillData->color_code }}"
                                                                    id="example-fileinput" class="form-control">
                                                            </div>
                                                        </div>


                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="example-select"
                                                                    class="form-label">Status</label>
                                                                <select name="status" class="form-select">
                                                                    <option value="active"
                                                                        {{ $skillData->status === 'active' ? 'selected' : '' }}>
                                                                        Active</option>
                                                                    <option value="inactive"
                                                                        {{ $skillData->status === 'inactive' ? 'selected' : '' }}>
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
                                <div id="danger-header-modal{{ $skillData->id }}" class="modal fade" tabindex="-1"
                                    role="dialog" aria-labelledby="danger-header-modalLabel{{ $skillData->id }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger">
                                                <h4 class="modal-title"
                                                    id="danger-header-modalLabe{{ $skillData->id }}l">Delete</h4>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h5 class="mt-0">Are You Went to Delete this ? </h5>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Close</button>
                                                <a href="{{ route('skill.delete', $skillData->id) }}"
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
                    <form method="post" action="{{ route('skill.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="" name="name" class="form-control"
                                        placeholder="Enter Name " required>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Details</label>
                                    <select class="form-select" name="skill_performance"
                                        aria-label="Default select example">
                                        <option selected>0%</option>
                                        <option value="25%">25%</option>
                                        <option value="50%">50%</option>
                                        <option value="75%">75%</option>
                                        <option value="100%">100%</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="example-fileinput" class="form-label">Color</label>
                                    <input type="color" name="color_code" id="example-fileinput" class="form-control">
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
