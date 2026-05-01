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
<style>
  label.required::after {
    content: " *";
    color: red;
    font-weight: bold;
  }
</style>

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

                  <h4 class="card-title">Add Vendor</h4>

                  <form id="vendorForm" class="forms-sample">
                    @csrf

                    <div class="row">

                      <!-- Vendor Details -->
                      <!-- <div class="col-md-6 form-group">
                        <label>Vendor ID</label>
                        <input type="text" class="form-control form-control-sm" name="vendor_id" required>
                      </div> -->

                      <div class="col-md-6 form-group">
                        <label class="required">Vendor Name</label>
                        <input type="text" class="form-control form-control-sm" placeholder="vendor name" name="vendor_name" required>
                      </div>

                      <div class="col-md-6 form-group">
                        <label class="required">Contact Person Name</label>
                        <input type="text" class="form-control form-control-sm" placeholder="contact name" name="contact_person_name" required>
                      </div>

                      <!-- <div class="col-md-6 form-group">
                        <label>Contact Phone</label>
                        <input type="text" class="form-control" name="contact_phone" required>
                      </div> -->
                      <div class="col-md-6 form-group">
                        <label class="required">Contact Phone</label>
                        <input
                          type="text"
                          class="form-control form-control-sm"
                          name="contact_phone"
                          placeholder="Phone number"
                          maxlength="10"
                          pattern="[0-9]{10}"
                          inputmode="numeric"
                          required
                          oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                      </div>


                      <div class="col-md-6 form-group">
                        <label class="required">Email</label>
                        <input type="email" class="form-control form-control-sm" required placeholder="email" name="email">
                      </div>

                      <div class="col-md-6 form-group">
                        <label>GST Number</label>
                        <input type="text" class="form-control form-control-sm" placeholder="gst number" name="gst_number">
                      </div>
                      <div class="col-md-6 form-group">
                        <label class="required">Create User</label>
                        <select name="is_user" class="form-control form-control-sm" required>
                          <option value="0">Vendor Only</option>
                          <option value="1">Vendor + User</option>
                        </select>
                      </div>
                      <div class="col-md-12 form-group">
                        <label>Registered Address</label>
                        <textarea class="form-control form-control-sm" name="registered_address" placeholder="Address" rows="3"></textarea>
                      </div>

                      <!-- Bank Details -->
                      <div class="col-12">
                        <h5 class="mt-4">Bank Details</h5>
                      </div>

                      <div class="col-md-6 form-group">
                        <label>Account Number</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Account number" name="account_number">
                      </div>

                      <div class="col-md-6 form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Account Holder Nsme" name="account_holder_name">
                      </div>

                      <div class="col-md-4 form-group">
                        <label>IFSC Code</label>
                        <input type="text" class="form-control form-control-sm" placeholder="ifsc code" name="ifsc_code">
                      </div>

                      <div class="col-md-4 form-group">
                        <label>Bank Name</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Bank Name" name="bank_name">
                      </div>

                      <div class="col-md-4 form-group">
                        <label>Branch Name</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Branch Name" name="branch_name">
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
              .getAttribute('content'),
            'Accept': 'application/json'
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
  </script>




</body>

</html>