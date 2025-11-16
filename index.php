<?php require_once "./include/header.php"; ?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Testing...</h1>

    <div class="row justify-content-center">
        <div class="col-md-10">

            <form class="row g-3" method="POST" action="receive.php">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="Email" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="Address" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input type="text" class="form-control" name="City" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Province</label>
                    <select class="form-select" name="province" required>
                        <option value="" disabled selected>Choose...</option>
                       <option>Alberta</option>
              <option>British Columbia</option>
              <option>Manitoba</option>
              <option>New Brunswick</option>
              <option>Newfoundland and Labrador</option>
              <option>Northwest Territories</option>
              <option>Nova Scotia</option>
              <option>Nunavut</option>
              <option>Ontario</option>
              <option>Prince Edward Island</option>
              <option>Quebec</option>
              <option>Saskatchewan</option>
              <option>Yukon</option>
                        <!-- your list... -->
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Postal Code</label>
                    <input type="text" class="form-control" name="Postal_Code" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-20">Submit</button>
                </div>
            </form>

            <div class="row justify-content-center mt-4">
                <div class="col-8">
                    <a href="viewrecords.php" class="btn btn-info w-100 mb-3">View Records</a>

                    <div class="btn-row d-flex">
                        <a href="primary_key.php" class="btn btn-success w-20 me-2">Primary Key</a>
                        <a href="delete.php" class="btn btn-danger w-70">To delete a record ,click this button</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once "./include/footer.php"; ?>