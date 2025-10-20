<?php
include 'src/header.php';

if(isset($_POST['simpan'])){
  $tggl  = date('Y-m-d', strtotime($_POST['tanggal_masuk']));
  $jml   = $_POST['jumlah_masuk'];
  $ket   = $_POST['keterangan'];

  $simpan = mysqli_query($koneksi, "INSERT INTO data_masuk VALUES('','$tggl','$jml','$ket')");
  echo "<script>alert('Data Berhasil Di Simpan');window.location='data_masuk.php'</script>";

}
?>
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Tambah Data Pemasukan</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <form action="" method="POST">
            <div class="form-group">
              <label class="form-control-label" for="tanggal_masuk">Tanggal</label>
              <input type="date" class="form-control" name="tanggal_masuk" autocomplete="off" required>
            </div>
            <div class="form-group">
              <label class="form-control-label" for="jumlah_masuk">Jumlah Pemasukan (Rp)</label>
              <input type="text" class="form-control" name="jumlah_masuk" autocomplete="off" placeholder="Input Jumlah Pemasukan (Rp)" required>
            </div>
            <div class="form-group">
              <label class="form-control-label" for="keterangan">Keterangan</label>
              <input type="text" class="form-control" name="keterangan" autocomplete="off" placeholder="Input Keterangan Pemasukan" required>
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