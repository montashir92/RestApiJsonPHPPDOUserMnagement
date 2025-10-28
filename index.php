<?php


include 'pertial/header.php'; ?>


<div class="row">
    <div class="col-md-122">
        <div class="card">
            <div class="card-header text-center">
                User Management System
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-header" id="formTitle">
                                Add User
                            </div>
                            <div class="card-body">
                                <form id="userForm">
                                    <input type="hidden" id="userId">
                                    <div class="mb-2">
                                        <label for="" class="form-label">Name</label>
                                        <input type="text" id="name" class="form-control shadow-none" required>
                                    </div>
                                    <div class="mb-2">
                                        <label for="" class="form-label">Email</label>
                                        <input type="email" id="email" class="form-control shadow-none" required>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" id="submitBtn" class="btn btn-success btn-sm">Add User</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                User List
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="userList">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>



<?php include 'pertial/footer.php'; ?>