<?php include 'layouts/header.php'; ?>
<?php include 'layouts/sidebar.php'; ?>
<?php include 'layouts/navbar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between mb-3">
        <h4>Students</h4>
        <button class="btn btn-dark" id="openAddStudent">Add Student</button>
    </div>

    <div class="card p-3">
        <table id="studentTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="addStudentModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Add Student</h5>
      </div>
      <div class="modal-body">
        <input type="text" id="name" class="form-control mb-2" placeholder="Name">
        <input type="text" id="studentClass" class="form-control mb-2" placeholder="Class">
      </div>
      <div class="modal-footer">
        <button class="btn btn-dark" id="saveStudent">Save</button>
      </div>
    </div>
  </div>
</div>

<?php include 'layouts/footer.php'; ?>