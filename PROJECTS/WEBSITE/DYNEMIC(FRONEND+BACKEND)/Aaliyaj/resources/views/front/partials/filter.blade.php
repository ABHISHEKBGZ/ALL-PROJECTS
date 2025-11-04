<style>
/* 🌈 Modern Filter Card Styling */
.filter-card {
    border: none;
    border-radius: 20px;
    background: linear-gradient(145deg, #ffffff, #f9f9f9);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}
.filter-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
}

.filter-card h5 {
    font-weight: 600;
    color: #0d6efd;
}

.filter-section {
    border-bottom: 1px dashed #ddd;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.form-label {
    font-size: 0.9rem;
    color: #555;
}

.form-control,
.form-select {
    border-radius: 10px;
    border: 1px solid #ddd;
    transition: 0.3s;
}
.form-control:focus,
.form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.form-check-input {
    cursor: pointer;
}
.form-check-label {
    cursor: pointer;
}

.btn-primary {
    border-radius: 10px;
    background: linear-gradient(135deg, #0d6efd, #0052cc);
    border: none;
    font-weight: 500;
    box-shadow: 0 3px 10px rgba(13, 110, 253, 0.3);
    transition: all 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #0052cc, #0d6efd);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
}

.btn-outline-secondary {
    border-radius: 10px;
}

/* ✨ Small devices adjustments */
@media (max-width: 576px) {
    .filter-card {
        padding: 1.5rem !important;
        border-radius: 16px;
    }
    .form-label {
        font-size: 0.85rem;
    }
}
</style>

<div class="card filter-card p-4">
    <form id="filterForm" name="searchForm">
        <h5 class="mb-3"><i class="fa fa-sliders-h me-2 text-primary"></i> Filter Services</h5>

        {{-- Keyword --}}
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-search me-2 text-primary"></i>Keyword</label>
            <input value="{{ Request::get('keyword') }}" type="text" placeholder="Search services..." class="form-control" name="keyword" id="keyword">
        </div>

        {{-- Location --}}
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-map-marker-alt me-2 text-danger"></i>Location</label>
            <input value="{{ Request::get('location') }}" type="text" placeholder="Enter city or area" class="form-control" name="location" id="location">
        </div>

        {{-- Category --}}
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-tools me-2 text-warning"></i>Service Type</label>
            <select name="category" id="category" class="form-select">
                <option value="">Select Service</option>
                @foreach ($categories as $category)
                    <option {{ Request::get('category') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Job Type --}}
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-clock me-2 text-info"></i>Timing</label>
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach ($jobTypes as $jobType)
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="jobType" value="{{ $jobType->id }}"
                            id="job-type-{{ $jobType->id }}" {{ in_array($jobType->id, $jobTypeArray) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="job-type-{{ $jobType->id }}">{{ $jobType->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Experience --}}
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-briefcase me-2 text-success"></i>Experience</label>
            <select name="experience" id="experience" class="form-select">
                <option value="">Select Experience</option>
                @for ($i = 0; $i <= 11; $i++)
                    @if ($i == 0)
                        <option value="0" {{ Request::get('experience') == 0 ? 'selected' : '' }}>No Experience</option>
                    @elseif ($i == 11)
                        <option value="11" {{ Request::get('experience') == 11 ? 'selected' : '' }}>10+ Years</option>
                    @else
                        <option value="{{ $i }}" {{ Request::get('experience') == $i ? 'selected' : '' }}>
                            {{ $i }} Year{{ $i > 1 ? 's' : '' }}
                        </option>
                    @endif
                @endfor
            </select>
        </div>

        {{-- Buttons --}}
        <div class="d-grid gap-2 mt-3">
            <button class="btn btn-primary" type="submit"><i class="fa fa-search me-1"></i> Search</button>
            <button type="button" id="clearFilters" class="btn btn-warning"><i class="fa fa-eraser me-1"></i> Clear Filters</button>
            <a href="{{ route('jobs') }}" class="btn btn-outline-secondary"><i class="fa fa-redo me-1"></i> Reset</a>
        </div>
    </form>
</div>

{{-- JS for Clear Filters --}}
<script>
document.getElementById('clearFilters').addEventListener('click', function() {
    // Clear all input fields
    document.getElementById('keyword').value = '';
    document.getElementById('location').value = '';
    document.getElementById('category').selectedIndex = 0;
    document.getElementById('experience').selectedIndex = 0;

    // Uncheck all job type checkboxes
    document.querySelectorAll("input[name='jobType']").forEach(cb => cb.checked = false);
});
</script>
