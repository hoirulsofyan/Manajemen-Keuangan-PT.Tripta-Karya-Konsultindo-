<?php 
include 'src/header.php'; 

$queryTahunGaji = mysqli_query($koneksi, "SELECT max(year(tanggal_gaji)) as MaxGaji FROM data_penggajian");
$dataTahunGaji  = mysqli_fetch_array($queryTahunGaji);

$queryTahunMasuk = mysqli_query($koneksi, "SELECT max(year(tanggal_masuk)) as MaxMasuk FROM data_masuk");
$dataTahunMasuk  = mysqli_fetch_array($queryTahunMasuk);

$queryTahunKeluar = mysqli_query($koneksi, "SELECT max(year(tanggal_keluar)) as MaxKeluar FROM data_keluar");
$dataTahunKeluar  = mysqli_fetch_array($queryTahunKeluar);
?>
    <!-- Main content -->
  <section class="content">
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"> <!-- Menggunakan grid sistem -->
      <div class="small-box bg-success">
        <div class="inner">
          <?php
          $query = mysqli_query($koneksi, "SELECT sum(banyak_gaji) as JumlahGaji FROM data_penggajian WHERE year(tanggal_gaji) = '$dataTahunGaji[MaxGaji]'");
          $data  = mysqli_fetch_array($query);
          ?>
          <h4><?= "Rp. ".number_format($data['JumlahGaji']) ?></h4>
          <p>/ TAHUN</p>
        </div>
        <div class="icon">
          <i class="fa fa-barcode"></i> 
        </div>
        <a href="data_penggajian.php" class="small-box-footer">PENGGAJIAN <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"> <!-- Menggunakan grid sistem -->
      <div class="small-box bg-warning">
        <div class="inner">
          <?php
          $query = mysqli_query($koneksi, "SELECT sum(jumlah_masuk) as JumlahMasuk FROM data_masuk WHERE year(tanggal_masuk) = '$dataTahunMasuk[MaxMasuk]'");
          $data  = mysqli_fetch_array($query);
          ?>
          <h4><?= "Rp. ".number_format($data['JumlahMasuk']) ?></h4>
          <p>/ TAHUN</p>
        </div>
        <div class="icon">
          <i class="fa fa-barcode"></i>
        </div>
        <a href="data_masuk.php" class="small-box-footer">PEMASUKAN <i class="fas fa-arrow-circle-right"></i></a>
    </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"> <!-- Menggunakan grid sistem -->
      <div class="small-box bg-danger">
        <div class="inner">
        <?php
          $query = mysqli_query($koneksi, "SELECT sum(jumlah) as JumlahKeluar FROM data_keluar WHERE year(tanggal_keluar) = '$dataTahunKeluar[MaxKeluar]'");
          $data  = mysqli_fetch_array($query);
          ?>
          <h4><?= "Rp. ".number_format($data['JumlahKeluar']) ?></h4>
          <p>/ TAHUN</p>
        </div>
        <div class="icon">
          <i class="fa fa-barcode"></i>
        </div>
        <a href="data_keluar.php" class="small-box-footer">PENGELUARAN <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>
</section>

      <!-- Default box -->
      <div class="box" style="margin-top: -100px;">
        <div class="box-header with-border">
          <h3 class="box-title"> Dashboard </h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
                    title="Ciutkan">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Hapus">
              <i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <!-- Isi kotak disini -->
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
          <!-- Konten footer kotak disini -->
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
    </section>
    <!-- /.konten -->
  </div>
  <!-- /.kontainer -->

  <?php include 'src/footer.php'; ?>