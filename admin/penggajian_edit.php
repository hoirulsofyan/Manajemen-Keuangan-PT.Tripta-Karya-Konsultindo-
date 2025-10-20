<?php
include 'src/header.php';

if(isset($_POST['simpan'])){
  $tggl  = date('Y-m-d', strtotime($_POST['tanggal_gaji']));
  $nip   = $_POST['nip'];
  $nama  = $_POST['nama_karyawan'];
  $gaji  = $_POST['banyak_gaji'];

  $simpan1 = mysqli_query($koneksi, "UPDATE data_penggajian SET nip = '$nip', tanggal_gaji = '$tggl', nama_karyawan = '$nama', banyak_gaji = '$gaji' WHERE id_penggajian = '$_GET[id_penggajian]'");

  $simpan2 = mysqli_query($koneksi, "UPDATE data_keluar SET tanggal_keluar = '$tggl', jumlah = '$gaji' WHERE id_keluar = '$_GET[id_penggajian]'");
  echo "<script>alert('Data Berhasil Di Simpan');window.location='data_penggajian.php'</script>";

}
?>
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Edit Data Penggajian</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <?php
          $id = $_GET['id_penggajian'];
          $query = mysqli_query($koneksi, "SELECT * FROM data_penggajian WHERE id_penggajian = '$id'");
          $data  = mysqli_fetch_array($query);
          ?>
          <form action="" method="POST">
            <div class="form-group">
              <label class="form-control-label" for="tanggal_gaji">Tanggal Penggajian</label>
              <input type="date" class="form-control" name="tanggal_gaji" value="<?= $data['tanggal_gaji'] ?>" autocomplete="off" required>
            </div>
            <div class="form-group">
              <label class="form-control-label" for="nip">NIP Karyawan</label>
              <input type="text" class="form-control" name="nip" autocomplete="off" value="<?= $data['nip'] ?>" placeholder="Input NIP Karyawan" required>
            </div>
            <div class="form-group">
              <label class="form-control-label" for="nama_karyawan">Nama Karyawan</label>
              <input type="text" class="form-control" name="nama_karyawan" autocomplete="off" value="<?= $data['nama_karyawan'] ?>" placeholder="Input Nama Karyawan" required>
            </div>
            <div class="form-group">
              <label class="form-control-label" for="banyak_gaji">Gaji Karyawan</label>
              <input type="text" class="form-control" name="banyak_gaji" autocomplete="off" value="<?= $data['banyak_gaji'] ?>" placeholder="Input Gaji Karyawan" required>
            </div>
            <div class="form-group">
              <button type="submit" class='d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm' name="simpan"><span aria-hidden="true"></span>Simpan</button>
            </div>
          </form>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
        
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php include 'src/footer.php'; ?>