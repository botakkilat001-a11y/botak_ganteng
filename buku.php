<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>buku</title>
</head>
<body>
    <div class="w-100">
<h1 class="mt-4">buku</h1>
<br>
<div class="mb-3 clearfix">
    <a href="?page=tambah_buku" class="btn btn-primary">tambah buku</a>
</div>

<div class="clearfix">
    <table class="table table-bordered" id="datatable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>judul</th>
                <th>Nama Kategori</th>
                <th>gambar</th>
                <th>penulis</th>
                <th>penerbit</th>
                <th>tahun terbit</th>
                <th>ISBN</th>
                <th>jumlah</th>
                <th>sinopsis</th>
                <th>Aksi</th>
                

               
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM buku");
            while ($data = mysqli_fetch_array($query)) :

            ?>
           <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['judul']; ?></td>
            <td><?= $data['id_kategori']; ?></td>
            <td>
                <?php if(!empty($data['gambar'])) : ?>
                    <img src="img/buku/<?= $data['gambar']; ?>" alt="<?= $data['judul']; ?>" width="85">
                <?php else : ?>
                    <span>Gambar tidak ada</span>
                <?php endif; ?>
                </td>
            <td><?= $data['penulis']; ?></td>
            <td><?= $data['penerbit']; ?></td>
            <td><?= $data['tahun_terbit']; ?></td>
            <td><?= $data['isbn']; ?></td>
            <td><?= $data['jumlah']; ?></td>
            <td><?= $data['sinopsis']; ?></td>
                  <td>
                    <a href="?page=buku_detail&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-info">detail</a>
                    <a href="?page=buku_ubah&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-secondary">ubah</a>
                    <a href="?page=buku_hapus&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-danger">Hapus</a>

                  </td>
                  </tr>
                 <?php endwhile ;?>
            </tbody>
        </table>
    </div>
</div>


</body>
</html>