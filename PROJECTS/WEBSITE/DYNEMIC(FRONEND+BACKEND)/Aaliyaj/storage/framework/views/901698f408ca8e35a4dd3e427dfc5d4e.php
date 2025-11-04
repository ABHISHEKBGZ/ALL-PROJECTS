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

        
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-search me-2 text-primary"></i>Keyword</label>
            <input value="<?php echo e(Request::get('keyword')); ?>" type="text" placeholder="Search services..." class="form-control" name="keyword" id="keyword">
        </div>

        
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-map-marker-alt me-2 text-danger"></i>Location</label>
            <input value="<?php echo e(Request::get('location')); ?>" type="text" placeholder="Enter city or area" class="form-control" name="location" id="location">
        </div>

        
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-tools me-2 text-warning"></i>Service Type</label>
            <select name="category" id="category" class="form-select">
                <option value="">Select Service</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option <?php echo e(Request::get('category') == $category->id ? 'selected' : ''); ?> value="<?php echo e($category->id); ?>">
                        <?php echo e($category->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-clock me-2 text-info"></i>Timing</label>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <?php $__currentLoopData = $jobTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jobType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="jobType" value="<?php echo e($jobType->id); ?>"
                            id="job-type-<?php echo e($jobType->id); ?>" <?php echo e(in_array($jobType->id, $jobTypeArray) ? 'checked' : ''); ?>>
                        <label class="form-check-label small" for="job-type-<?php echo e($jobType->id); ?>"><?php echo e($jobType->name); ?></label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="filter-section">
            <label class="form-label fw-semibold"><i class="fa fa-briefcase me-2 text-success"></i>Experience</label>
            <select name="experience" id="experience" class="form-select">
                <option value="">Select Experience</option>
                <?php for($i = 0; $i <= 11; $i++): ?>
                    <?php if($i == 0): ?>
                        <option value="0" <?php echo e(Request::get('experience') == 0 ? 'selected' : ''); ?>>No Experience</option>
                    <?php elseif($i == 11): ?>
                        <option value="11" <?php echo e(Request::get('experience') == 11 ? 'selected' : ''); ?>>10+ Years</option>
                    <?php else: ?>
                        <option value="<?php echo e($i); ?>" <?php echo e(Request::get('experience') == $i ? 'selected' : ''); ?>>
                            <?php echo e($i); ?> Year<?php echo e($i > 1 ? 's' : ''); ?>

                        </option>
                    <?php endif; ?>
                <?php endfor; ?>
            </select>
        </div>

        
        <div class="d-grid gap-2 mt-3">
            <button class="btn btn-primary" type="submit"><i class="fa fa-search me-1"></i> Search</button>
            <button type="button" id="clearFilters" class="btn btn-warning"><i class="fa fa-eraser me-1"></i> Clear Filters</button>
            <a href="<?php echo e(route('jobs')); ?>" class="btn btn-outline-secondary"><i class="fa fa-redo me-1"></i> Reset</a>
        </div>
    </form>
</div>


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
<?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/partials/filter.blade.php ENDPATH**/ ?>