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

                  <h4 class="card-title">Add User</h4>

                  <form id="userForm" class="forms-sample">
                    @csrf

                    <div class="row">

                      <div class="col-md-6 form-group">
                        <label>User Name</label>
                        <input type="text"
                          class="form-control form-control-sm"
                          name="name"
                          placeholder="Enter name"
                          required>
                      </div>

                      <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email"
                          class="form-control form-control-sm"
                          name="email"
                          placeholder="Enter email"
                          required>
                      </div>

                      <div class="col-md-6 form-group">
                        <label>Password</label>
                        <input type="password"
                          class="form-control form-control-sm"
                          name="password"
                          placeholder="Enter password"
                          required>
                      </div>

                      <!-- <div class="col-md-6 form-group">
                        <label>Role ID</label>
                        <input type="number"
                          class="form-control form-control-sm"
                          name="role"
                          placeholder="1"
                          required>
                      </div> -->

                      <div class="col-md-6 form-group">
                        <label>Role</label>

                        <select name="role" id="roleSelect" class="form-control form-control-sm" required
                          onchange="document.getElementById('role_name').value=this.options[this.selectedIndex].text;">
                          <option value="">Select Role</option>
                          <option value="1" {{ (isset($user) && $user->role == 1) ? 'selected' : '' }}>Admin</option>
                          <option value="2" {{ (isset($user) && $user->role == 2) ? 'selected' : '' }}>Sub Admin</option>
                          <option value="3" {{ (isset($user) && $user->role == 3) ? 'selected' : '' }}>Vendor</option>
                          <option value="4" {{ (isset($user) && $user->role == 4) ? 'selected' : '' }}>Employee</option>
                          <option value="5" {{ (isset($user) && $user->role == 5) ? 'selected' : '' }}>Customer</option>
                        </select>

                        <input type="hidden" name="role_name" id="role_name"
                          value="{{ $user->role_name ?? '' }}">
                      </div>


                      <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm" required>
                          <option value="">Select</option>
                          <option value="1">Active</option>
                          <option value="0">Inactive</option>
                        </select>
                      </div>

                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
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
  <!-- 
  <script>
    document.getElementById('vendorForm').addEventListener('submit', async function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      try {
        const response = await fetch('{{ route("vendor.store") }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document
              .querySelector('meta[name="csrf-token"]')
              .getAttribute('content')
          },
          body: formData
        });

        const result = await response.json();

        if (!response.ok) {
          alert('Error: ' + (result.message || 'Something went wrong'));
          return;
        }

        alert('Vendor added successfully ✅');
        this.reset();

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
        const response = await fetch('{{ route("user.ustore") }}', {
          method: 'POST',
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

        alert('User added successfully ✅');
        this.reset();

      } catch (error) {
        console.error(error);
        alert('Server / Network error');
      }
    });
  </script>




</body>

</html>