<div class="container-fluid">
    <h1 class="h3 rb-4 text-gray-800">kategori</h1>
    <div class="chart-shadow rb-4">
        <div class="card-body">
            <form action="" method="POST">
                <?php
                if(isset($_POST['submit'])) {
                    $buku = strtolower($_POST['buku']);
                    $cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE LOWER(buku)='$buku'");
                    $check = mysqli_num_rows($cek);
                    if ($check > 0) {
                        echo "buku yang dimasukkan sama";

                    }else {
                        $query = mysqli_query($koneksi, "INSERT INTO buku (buku) VALUES ('$buku')");
                        if ($query) {
                            echo '<script>alert("buku berhasil ditambahkan...!!!"); </script>';
                        } else {
                            echo '<script>alert("buku gagal ditambahkan...!!!"); </script>';
                        }
                    }
                }
                   
                ?>
                <div class="row mb-3">
                    <label class="col-md-3 col-from-label">nama buku</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="buku" placeholder="masukan nama buku" required>

                    </div>
                    

                </div>
                <div class="row">
                    <div class="col-md-9 offsset-md-3">
                        <button type="submit" class="btn btn-primary" name="submit" value="submit">
                                simpan
                        </button>
                        <button type="reset" class="btn btn-secondary">
                                edit
                        </button>
                        <a href="?page=buku" class="btn btn-danger">
                                kembali
                        </a>
                    </div>
                </div>
        </from>
                
        </div>
    </div>
</div>