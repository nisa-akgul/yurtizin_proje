<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetici Paneli</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-danger">Gelen İzin Talepleri</h2>
        <a href="<?php echo base_url('index.php/yonetici/index'); ?>" class="btn btn-primary btn-sm">Listeyi Yenile</a>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">
            <table class="table table-striped table-hover m-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>TC No</th>
                        <th>Gidiş Tarihi</th>
                        <th>Dönüş Tarihi</th>
                        <th>Durum</th>
                        <th style="width: 250px;">İşlem</th> </tr>
                </thead>
                <tbody>
                    <?php if(isset($tum_izinler) && !empty($tum_izinler)): ?>
                        <?php foreach ($tum_izinler as $izin): ?>
                            <tr>
                                <td><?php echo $izin['ad'] . ' ' . $izin['soyad']; ?></td>
                                
                                <td><?php echo $izin['tc_no']; ?></td>
                                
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
                                
                                <td>
                                    <a href="<?php echo base_url('index.php/yonetici/sil/'.$izin['id']); ?>" 
                                       class="btn btn-sm btn-secondary"
                                       onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">
                                       Sil
                                    </a>

                                    <?php if($izin['durum'] == 'bekliyor'): ?>
                                        <span class="mx-1">|</span> <div class="btn-group" role="group">
                                            <a href="<?php echo base_url('index.php/yonetici/onayla/'.$izin['id']); ?>" class="btn btn-sm btn-success" onclick="return confirm('Onaylıyor musunuz?')">Onayla</a>
                                            <a href="<?php echo base_url('index.php/yonetici/reddet/'.$izin['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reddediyor musunuz?')">Reddet</a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small ml-2">İşlem Tamam</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center p-3">Henüz hiç izin talebi yok.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>