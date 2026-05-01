<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Add Vendor</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- plugins:css -->
    <link rel="stylesheet" href="../../assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">

    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>

<body>
    <div class="container-scroller">

        @include('partials.navbar')

        <div class="container-fluid page-body-wrapper">
            @include('partials.sidebar')

            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">

                                    <h4 class="card-title">Edit User</h4>

                                    <form id="userForm"

                                        action="{{ route('user.uupdate') }}"
                                        method="POST"
                                        class="forms-sample">

                                        @csrf
                                        @method('PUT')

                                        <div class="row">

                                            <div class="col-md-6 form-group">
                                                <label>User Name</label>
                                                <input type="text"
                                                    class="form-control form-control-sm"
                                                    name="name"
                                                    value="{{ $users['name'] ?? '' }}"
                                                    required>
                                            </div>

                                            <div class="col-md-6 form-group">
                                                <label>Email</label>
                                                <input type="email"
                                                    class="form-control form-control-sm"
                                                    name="email"
                                                    value="{{ $users['email'] ?? '' }}"
                                                    required>
                                                <input type="hidden" name="id" value="{{ $users['id'] }}">

                                            </div>

                                            <div class="col-md-6 form-group">
                                                <label>Password (leave blank if no change)</label>
                                                <input type="password"
                                                    class="form-control form-control-sm"
                                                    name="password"
                                                    value="{{ $users['password'] ?? '' }}"
                                                    placeholder="Enter new password">
                                            </div>

                                            <!-- <div class="col-md-6 form-group">
                                                <label>Role ID</label>
                                                <input type="number"
                                                    class="form-control form-control-sm"
                                                    name="role"
                                                    value="{{ $users['role'] ?? '' }}"
                                                    required>
                                            </div> -->

                                            <!-- <div class="col-md-6 form-group">
                                                <label>Role</label>
                                                <input type="text"
                                                    class="form-control form-control-sm"
                                                    name="role_name"
                                                    value="{{ $users['role_name'] ?? '' }}"
                                                    required>
                                            </div> -->

                                            <div class="col-md-6 form-group">
                                                <label>Role</label>

                                                <select name="role"
                                                    id="roleSelect"
                                                    class="form-control form-control-sm"
                                                    required
                                                    onchange="document.getElementById('role_name').value=this.options[this.selectedIndex].text;">

                                                    <option value="">Select Role</option>

                                                    <option value="1" {{ $users['role'] == 1 ? 'selected' : '' }}>Admin</option>
                                                    <option value="2" {{ $users['role'] == 2 ? 'selected' : '' }}>Sub Admin</option>
                                                    <option value="3" {{ $users['role'] == 3 ? 'selected' : '' }}>Vendor</option>
                                                    <option value="4" {{ $users['role'] == 4 ? 'selected' : '' }}>Employee</option>
                                                    <option value="5" {{ $users['role'] == 5 ? 'selected' : '' }}>Customer</option>

                                                </select>

                                                <input type="hidden"
                                                    name="role_name"
                                                    id="role_name"
                                                    value="{{ $users['role_name'] }}">
                                            </div>



                                            <div class="col-md-6 form-group">
                                                <label>Status</label>
                                                <select name="status" class="form-control form-control-sm" required>
                                                    <option value="">Select</option>
                                                    <option value="1" {{ ($users['status'] ?? '') == 1 ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ ($users['status'] ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>

                                        </div>

                                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                                        <button type="reset" class="btn btn-light mt-3">Cancel</button>
                                    </form>



                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted">Copyright © 2023 BootstrapDash</span>
                    </div>
                </footer>

            </div>
        </div>
    </div>

    <!-- scripts -->
    <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../../assets/js/off-canvas.js"></script>
    <script src="../../assets/js/template.js"></script>
    <!-- <script>
        document.getElementById('userForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {
                const response = await fetch(this.action, {
                    method: 'POST', // PUT via _method
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok) {
                    alert(result.message || 'Something went wrong');
                    return;
                }

                alert('User updated successfully ✅');

            } catch (error) {
                console.error(error);
                alert('Server / Network error');
            }
        });
    </script> -->

    <script>
        document.getElementById('userForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {

                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    alert(data.message || 'Update failed');
                    return;
                }

                alert(data.message);

            } catch (error) {
                console.error(error);
                alert('Server / Network error');
            }
        });
    </script>





</body>

</html>