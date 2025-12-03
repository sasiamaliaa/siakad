<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">
          <h3 class="mb-0">UIN Prof K.H. Saifuddin Zuhri Purwokerto</h3>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Contact </a></li>
            <li class="breadcrumb-item active" aria-current="page">Theme Customize</li>
          </ol>
        </div>
      </div>
      <!--end::Row-->

      <!-- Form Tengah -->
      <div class="form-container">
        <form method="post" action="#">
          <table>
            <tr>
              <td>Password Lama</td>
              <td><input class="form-control" type="password" name="pwdlama" required></td>
            </tr>
            <tr>
              <td>Password Baru</td>
              <td><input class="form-control" type="password" name="pwdbaru1" required></td>
            </tr>
            <tr>
              <td>Ulangi Password Baru</td>
              <td><input class="form-control" type="password" name="pwdbaru2" required></td>
            </tr>
            <tr>
              <td></td>
              <td><input type="submit" name="btnsimpan" value="Simpan" class="btn btn-primary"></td>
            </tr>
          </table>
        </form>
      </div>

      <?php
      if (isset($_POST['btnsimpan'])) {
        $pwdbaru1 = $_POST['pwdbaru1'];
        $pwdbaru2 = $_POST['pwdbaru2'];

        if ($pwdbaru1 != $pwdbaru2) {
          echo "<script>alert('Password tidak sama!');</script>";
        } else {
          echo "<script>alert('Password berhasil diubah');</script>";
        }
      }
      ?>
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
</main>

<!-- CSS Tambahan -->
<style>
  .form-container {
    display: flex;
    justify-content: center;
    /* Horizontal tengah */
    align-items: center;
    /* Vertikal tengah */
    height: 70vh;
    /* Sesuaikan tinggi area */
  }

  table td {
    padding: 10px;
  }

  input.form-control {
    width: 250px;
  }
</style>