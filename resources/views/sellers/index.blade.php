@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Sellers List</h3>
        <button type="button" class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addSellerModal">
            <i class="bi bi-plus-lg me-1"></i> Add
        </button>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
    <thead class="table-light">
        <tr class="text-uppercase small text-muted">
            <th>#</th>
            <th>Profile</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Country</th>
            <th>State</th>
            <th>Skills</th>
            <th>Role</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($sellers as $seller)
            <tr>
                <td class="fw-semibold">{{ $loop->iteration }}</td>

                <!-- Profile Image -->
                <td>
                   <img
                    src="{{ asset('public/'.$seller->profile_image) }}"
                    class="rounded-circle border shadow-sm"
                    width="45"
                    height="45"
                    style="object-fit: cover;"
                >

                </td>

                <td class="fw-medium">{{ $seller->email }}</td>
                <td>{{ $seller->mobile }}</td>
                <td>{{ $seller->country ?? '-' }}</td>
                <td>{{ $seller->state ?? '-' }}</td>

                <!-- Skills -->
           
                  <td>
                    {{ $seller->skills }}
                </td>


               


                <!-- Role -->
                <td>
                    <span class="badge bg-success">
                        {{ ucfirst($seller->role) }}
                    </span>
                </td>

                <!-- Created At -->
                <td class="text-muted small">
                    {{ $seller->created_at->format('d M Y') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                    No sellers found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end align-items-center p-3 border-top">
                <span class="me-2 small text-muted">10 per page</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link">‹</a></li>
                        <li class="page-item active"><a class="page-link">1</a></li>
                        <li class="page-item"><a class="page-link">›</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Add Seller Modal -->
    <div class="modal fade" id="addSellerModal" tabindex="-1" aria-labelledby="addSellerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="addSellerModalLabel">
                        <i class="bi bi-person-plus-fill me-2"></i> Add Seller
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('sellers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body py-4">

                      <!-- Profile Image -->
                    <div class="mb-4 text-center">
                        <label class="d-inline-block position-relative cursor-pointer">
                            <img id="previewImage"
                                 src="{{ asset('images/default-profile.png') }}"
                                 class="rounded-circle shadow-sm border"
                                 width="80"
                                 height="80"
                                 style="object-fit: cover; cursor: pointer;">
                            <span class="position-absolute bottom-0 end-0 bg-success text-white rounded-circle p-1">
                                <i class="bi bi-camera-fill small"></i>
                            </span>
                            <input type="file" name="profile_image" class="d-none" onchange="previewFile(this)">
                        </label>
                        <div class="small text-muted mt-2">Click image to upload</div>
                    </div>

                        <div class="row g-3">
                            <!-- Name & Email -->
                           
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control rounded-3" placeholder="Enter email" required>
                            </div>

                            <!-- Mobile & Password -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mobile</label>
                                <input type="text" name="mobile" class="form-control rounded-3" placeholder="Mobile number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required minlength="6">
                            </div>

                            <!-- Country & State -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Country</label>
                                <input type="text" name="country" class="form-control rounded-3" placeholder="Country">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">State</label>
                                <input type="text" name="state" class="form-control rounded-3" placeholder="State">
                            </div>

                           <!-- Skills -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Skills</label>
                        
                            <div class="border rounded-3 p-2">
                                <div id="skillTags" class="d-flex flex-wrap gap-2 mb-2"></div>
                        
                                <div class="input-group">
                                    <input type="text" id="skillInput" class="form-control border-0"
                                           placeholder="Type skill and press Enter">
                                </div>
                            </div>
                        
                            <input type="hidden" name="skills[]" id="skillsHidden">
                        </div>

                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn-success shadow-sm rounded-3">
                            <i class="bi bi-check-circle me-1"></i> Add Seller
                        </button>
                        <button type="button" class="btn btn-secondary shadow-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<!-- Image Preview Script -->
<script>
function previewFile(input){
    const file = input.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('previewImage').src = reader.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>
<script>
let skills = [];

document.getElementById('skillInput').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        let value = this.value.trim();
        if (value && !skills.includes(value)) {
            skills.push(value);
            renderSkills();
        }
        this.value = '';
    }
});

function renderSkills() {
    const container = document.getElementById('skillTags');
    container.innerHTML = '';

    skills.forEach((skill, index) => {
        container.innerHTML += `
            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">
                ${skill}
                <i class="bi bi-x ms-1 cursor-pointer"
                   onclick="removeSkill(${index})"></i>
                <input type="hidden" name="skills[]" value="${skill}">
            </span>
        `;
    });
}

function removeSkill(index) {
    skills.splice(index, 1);
    renderSkills();
}
</script>

@endsection
