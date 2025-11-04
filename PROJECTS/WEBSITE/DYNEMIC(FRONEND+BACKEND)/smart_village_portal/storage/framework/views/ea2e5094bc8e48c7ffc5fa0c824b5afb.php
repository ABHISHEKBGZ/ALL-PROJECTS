<h1>Add New Scheme</h1>
<form method="POST" action="/admin/schemes" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <label>Title: <input type="text" name="title" class="form-control"></label><br>
    <label>Description: <textarea name="description"></textarea></label><br>
    <label>Eligibility: <input type="text" name="eligibility"></label><br>
    <label>Upload Document: <input type="file" name="document"></label><br>
    <button type="submit">Add Scheme</button>
</form>
<?php /**PATH /Users/mac/Desktop/smart_village_portal_full/smart_village_portal/resources/views/admin/scheme_create.blade.php ENDPATH**/ ?>