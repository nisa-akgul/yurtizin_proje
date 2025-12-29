<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci İzin Paneli</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>İzin Talep Formu</h4>
        </div>
        <div class="card-body">
            <form action="<?php echo base_url('index.php/ogrenci/talep_gonder'); ?>" method="post">
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Adınız:</label>
                        <input type="text" name="ad" class="form-control" placeholder="Örn: Nisa" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Soyadınız:</label>
                        <input type="text" name="soyad" class="form-control" placeholder="Örn: Akgül" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>TC Kimlik No:</label>
                    <input type="text" name="tc_no" class="form-control" maxlength="11" required>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Gidiş Tarihi:</label>
                        <input type="date" name="gidis_tarihi" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Dönüş Tarihi:</label>
                        <input type="date" name="donus_tarihi" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Açıklama (Mazeret):</label>
                    <textarea name="aciklama" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-block">İzin İste</button>
            </form>
        </div>
    </div>

    <hr class="my-5">

    <h3>Önceki İzinlerim</h3>
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>Ad Soyad</th>
                <th>Gidiş Tarihi</th>
                <th>Dönüş Tarihi</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($gecmis_izinler) && !empty($gecmis_izinler)): ?>
                <?php foreach ($gecmis_izinler as $izin): ?>
                    <tr>
                        <td><?php echo $izin['ad'] . ' ' . $izin['soyad']; ?></td>
                        <td><?php echo date('d.m.Y', strtotime($izin['gidis_tarihi'])); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($izin['donus_tarihi'])); ?></td>
                        <td>
                            <?php if($izin['durum'] == 'bekliyor'): ?>
                                <span class="badge badge-warning">Bekliyor</span>
                            <?php elseif($izin['durum'] == 'onaylandi'): ?>
                                <span class="badge badge-success">Onaylandı</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Reddedildi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Henüz izin talebiniz yok.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>