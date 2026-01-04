@extends('admin.app')
@section('admin_content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                                <li class="breadcrumb-item active">Site Setting</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Site Setting</h4>
                    </div>
                </div>
            </div>
            <!-- Form row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="header-title">My Info</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('setting.createOrUpdate', $users ? $users->id : null) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row g-2">
                                    <div class="mb-3">
                                        <div class="row align-items-center">
                                            <!-- Left: Personal info -->
                                            <div class="col-md-6">
                                                <h4 class="header-text m-0">Personal info</h4>
                                            </div>

                                            <!-- Right: Dropzone -->
                                            <div class="col-md-6 d-flex justify-content-end">
                                                <div id="dropzoneWrapperAdd"
                                                    class="border rounded position-relative d-flex flex-column justify-content-end"
                                                    style="width: 140px; height: 150px;">
                                                    @if ($users && $users->image)
                                                        <img src="{{ asset($users->image) }}" id="img-preview"
                                                            alt="" style="max-width:100%; max-height:100%;">
                                                    @else
                                                        <img src="" id="img-preview" alt=""
                                                            style="max-width:100%; max-height:100%; display:none;">
                                                    @endif
                                                    <input type="file" name="image" id="image-input-add"
                                                        accept="image/*"
                                                        style="opacity: 0; position:absolute; top:0; left:0; width:100%; height:100%; cursor:pointer;"
                                                        onchange="previewImage(this)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ $users ? $users->name : '' }}" placeholder="Enter Name">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label for="inputEmail4" class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $users ? $users->email : '' }}" placeholder="Enter Email">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="number" class="form-control" name="phone"
                                            value="{{ $users ? $users->phone : '' }}" placeholder="Phone">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="current_designation" class="form-label">Current Designation</label>
                                        <input type="text" class="form-control" name="current_designation"
                                            value="{{ $users ? $users->current_designation : '' }}"
                                            placeholder="Enter Current Designation">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="address" class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address"
                                            value="{{ $users ? $users->address : '' }}" placeholder="Enter Address">
                                    </div>
                                </div>

                                <div class="row g-2">
                                    <div class="mb-3">
                                        <h4 class="header-text">Basic info</h4>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="inputEmail4" class="form-label">Father Name</label>
                                        <input type="text" class="form-control" name="father_name"
                                            value="{{ $users ? $users->father_name : '' }}" placeholder="Enter Father Name">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="address" class="form-label">Mother Name</label>
                                        <input type="text" class="form-control" name="mother_name"
                                            value="{{ $users ? $users->mother_name : '' }}"
                                            placeholder="Enter Mother Name">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label for="short_description" class="form-label">Emargency phone</label>
                                        <input type="number" class="form-control" name="emergency_phone"
                                            value="{{ $users ? $users->emergency_phone : '' }}"
                                            placeholder="Enter Emargency Phone">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="address" class="form-label">NID Number</label>
                                        <input type="text" class="form-control" name="national_id"
                                            value="{{ $users ? $users->national_id : '' }}"
                                            placeholder="Enter Nid Number">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="blood_group" class="form-label">Blood Group</label>
                                        <select class="form-select" name="blood_group" id="blood_group">
                                            <option value="" disabled
                                                {{ !$users || !$users->blood_group ? 'selected' : '' }}>Select
                                                Blood Group</option>
                                            <option value="A+"
                                                {{ $users && $users->blood_group == 'A+' ? 'selected' : '' }}>
                                                A+</option>
                                            <option value="A-"
                                                {{ $users && $users->blood_group == 'A-' ? 'selected' : '' }}>
                                                A-</option>
                                            <option value="B+"
                                                {{ $users && $users->blood_group == 'B+' ? 'selected' : '' }}>
                                                B+</option>
                                            <option value="B-"
                                                {{ $users && $users->blood_group == 'B-' ? 'selected' : '' }}>
                                                B-</option>
                                            <option value="AB+"
                                                {{ $users && $users->blood_group == 'AB+' ? 'selected' : '' }}>
                                                AB+</option>
                                            <option value="AB-"
                                                {{ $users && $users->blood_group == 'AB-' ? 'selected' : '' }}>
                                                AB-</option>
                                            <option value="O+"
                                                {{ $users && $users->blood_group == 'O+' ? 'selected' : '' }}>
                                                O+</option>
                                            <option value="O-"
                                                {{ $users && $users->blood_group == 'O-' ? 'selected' : '' }}>
                                                O-</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="row g-2">
                                    <div class="mb-3 col-md-4">
                                        <label for="inputPassword4" class="form-label">Facebook Link</label>
                                        <input type="text" class="form-control" name="facebook_link"
                                            value="{{ $users ? $users->facebook_link : '' }}"
                                            placeholder="Facebook Link">
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label for="twitter_link" class="form-label">Linkenid Link</label>
                                        <input type="text" class="form-control" name="linkedin_link"
                                            value="{{ $users ? $users->linkedin_link : '' }}"
                                            placeholder="Linkenid Link">
                                    </div>
                                </div>

                                <div class="row g-2">
                                    <!-- Website Link -->
                                    <div class="mb-3 col-md-4">
                                        <label for="site_link" class="form-label">Website Link</label>
                                        <input type="text" class="form-control" name="website_link"
                                            value="{{ $users ? $users->website_link : '' }}"
                                            placeholder="Enter Website Link">
                                    </div>

                                    <!-- CV Path -->
                                    <div class="mb-3 col-md-4">
                                        <label for="cv_path" class="form-label">Upload CV</label>
                                        <input type="file" class="form-control" name="cv_path"
                                            accept=".pdf,.doc,.docx">
                                        @if ($users && $users->cv_path)
                                            <a href="{{ asset($users->cv_path) }}" target="_blank">View
                                                CV</a>
                                        @endif
                                    </div>

                                    <!-- Resume Path -->
                                    <div class="mb-3 col-md-4">
                                        <label for="resume_path" class="form-label">Upload Resume</label>
                                        <input type="file" class="form-control" name="resume_path"
                                            accept=".pdf,.doc,.docx">
                                        @if ($users && $users->resume_path)
                                            <a href="{{ asset($users->resume_path) }}" target="_blank">View Resume</a>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label for="linkedin_link" class="form-label">About Details</label>
                                    <textarea class="form-control" name="details" rows="5" placeholder="Enter Details">{{ strip_tags($users ? $users->details : '') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


    <script>
        function previewImage(input) {
            const img = document.getElementById('img-preview');
            if (input.files && input.files[0]) {
                img.src = URL.createObjectURL(input.files[0]);
                img.style.display = 'block';
            }
        }
    </script>
