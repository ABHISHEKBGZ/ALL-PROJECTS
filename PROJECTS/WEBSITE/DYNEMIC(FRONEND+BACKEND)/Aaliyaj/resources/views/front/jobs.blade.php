@extends('front.layouts.app')

@section('main')
<section class="section-3 py-4 bg-light">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-center text-md-start mb-3 mb-md-0">Find Services</h2>
            <form id="sortForm" class="d-flex justify-content-center justify-content-md-end w-100 w-md-auto">
                <select name="sort" id="sort" class="form-select w-75 w-md-auto shadow-sm">
                    <option value="1" {{ Request::get('sort') == '1' ? 'selected' : '' }}>Latest</option>
                    <option value="0" {{ Request::get('sort') == '0' ? 'selected' : '' }}>Oldest</option>
                </select>
            </form>
        </div>

        <div class="row g-4">

            {{-- Desktop Sidebar Filter --}}
            <div class="col-md-4 col-lg-3 d-none d-md-block">
                @include('front.partials.filter')
            </div>

            {{-- Job Listings --}}
            <div class="col-12 col-md-8 col-lg-9">
                <div class="job_listing_area">
                    <div class="row g-4">
                        @if ($jobs->isNotEmpty())
                            @foreach ($jobs as $job)
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="card border-0 shadow-sm h-100 rounded-4 hover-shadow transition-all">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="fw-semibold mb-2 text-primary">{{ $job->title }}</h5>
                                            <p class="text-muted small flex-grow-1">{{ Str::words(strip_tags($job->description), 10, '...') }}</p>

                                            <div class="p-2 rounded bg-light mb-3">
                                                <p class="mb-1"><i class="fa fa-map-marker text-danger me-2"></i> {{ $job->location }}</p>
                                                <p class="mb-1"><i class="fa fa-clock text-info me-2"></i> {{ $job->jobType->name }}</p>
                                                @if (!is_null($job->salary))
                                                    <p class="mb-0"><i class="fa fa-rupee-sign text-success me-2"></i> {{ $job->salary }}</p>
                                                @endif
                                            </div>

                                            <a href="{{ route('jobDetail', $job->id) }}" class="btn btn-outline-primary mt-auto rounded-pill">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="col-12">
                                {{ $jobs->withQueryString()->links() }}
                            </div>
                        @else
                            <div class="col-12 text-center py-5">
                                <h5 class="text-muted">No Services Found.</h5>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Mobile Filter Button (Sticky Bottom Right) --}}
    <button class="btn btn-primary d-md-none filter-sticky-btn " type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilter" aria-controls="mobileFilter">
        <i class="fa fa-filter me-1"></i> Filter
    </button>

</section>

{{-- Offcanvas Mobile Filter --}}
<div class="offcanvas offcanvas-bottom rounded-top-4" tabindex="-1" id="mobileFilter" aria-labelledby="mobileFilterLabel" style="height: 90vh;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold" id="mobileFilterLabel"><i class="fa fa-filter me-2"></i> Filter Options</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @include('front.partials.filter')
    </div>
</div>
@endsection

@section('customjs')
<script>
$(document).ready(function () {
    // Filter form submit
    $("#filterForm").submit(function (e) {
        e.preventDefault();

        let url = '{{ route("jobs") }}?';
        const keyword = $("#keyword").val();
        const location = $("#location").val();
        const category = $("#category").val();
        const experience = $("#experience").val();
        const sort = $("#sort").val();
        const checkedJobTypes = $("input[name='jobType']:checked").map(function() {
            return $(this).val();
        }).get();

        if (keyword) url += '&keyword=' + keyword;
        if (location) url += '&location=' + location;
        if (category) url += '&category=' + category;
        if (experience) url += '&experience=' + experience;
        if (checkedJobTypes.length > 0) url += '&jobType=' + checkedJobTypes.join(',');
        if (sort) url += '&sort=' + sort;

        window.location.href = url;
    });

    // Auto submit when sort changes
    $("#sort").change(function () {
        $("#filterForm").submit();
    });
});
</script>

<style>
/* Sticky mobile filter button */
.filter-sticky-btn {
    position: fixed;
    bottom: 90px; /* Position above bottom navigation (70px) + some margin */
    left: 20px; /* Move to left side */
    z-index: 1055;
    border-radius: 50px;
    padding: 0.75rem 1.25rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
    border: none;
    color: white;
    font-weight: 500;
    transition: all 0.3s ease;
}

.filter-sticky-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 7px 20px rgba(0,0,0,0.3);
}

/* Ensure pagination doesn't overlap with filter button */
@media (max-width: 767px) {
    .pagination {
        margin-bottom: 80px; /* Add space below pagination */
        padding-bottom: 20px;
    }

    .job_listing_area .row .col-12:last-child {
        margin-bottom: 60px; /* Extra space for the last pagination container */
    }
}
</style>
@endsection
