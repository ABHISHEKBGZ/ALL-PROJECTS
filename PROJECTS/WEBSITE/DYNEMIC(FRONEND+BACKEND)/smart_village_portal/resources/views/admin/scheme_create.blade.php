<h1>Add New Scheme</h1>
<form method="POST" action="/admin/schemes" enctype="multipart/form-data">
    @csrf
    <label>Title: <input type="text" name="title" ></label><br>
    <label>Description: <textarea name="description"></textarea></label><br>
    <label>Eligibility: <input type="text" name="eligibility"></label><br>
    <label>Upload Document: <input type="file" name="document"></label><br>
    <button type="submit">Add Scheme</button>
</form>
