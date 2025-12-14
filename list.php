  <h1>Tabel Buku Tamu</h1>
        <a href="index.php?p=create" class="btn btn-primary">Input Buku Tamu</a>
        <br></br>
        <table class="table table-striped table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Email</th>
      <th scope="col">Komentar</th>
      <th scope="col">Timestamp</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
        require 'koneksi.php';
        $tampil = $koneksi->query("SELECT * FROM tamu");
        $no = 1;
        while ($data = $tampil->fetch_assoc()) {
        $time = $data['date_created'];
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $data['nama']; ?></td>
      <td><?= $data['email']; ?></td>
      <td><?= $data['komentar']; ?></td>
      <td><?= date('d M Y H:i:s', strtotime($time)) ?></td>
      <td>
        <a href="index.php?id=<?= $data['id']; ?>&p=edit" class="btn btn-warning btn-sm">Edit</a>
        <a href="proses.php?id=<?= $data['id'];?>&aksi=hapus" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>