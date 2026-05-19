<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>kategori</title>
</head>
<body>
    <div class="w-100">
<h1 class="mt-4">Kategori buku</h1>

<div class="mb-3 clearfix">
    <a href="?page=kategori_tambah" class="btn btn-primary">tambah data</a>
</div>

<div class="clearfix">
    <table class="table table-bordered" id="datatable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
               
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM kategori");
            while ($data = mysqli_fetch_array($query)) :

            ?>
           <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['kategori']; ?></td>
                  <td>
                    <a href="?page=kategori_edit&id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-info">Edit</a>
                    <a href="?page=kategori_hapus&id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-danger">Hapus</a>

                  </td>
                  </tr>
                 <?php endwhile ;?>
            </tbody>
        </table>
    </div>
</div>


</body>
</html>