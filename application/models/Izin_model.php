<?php
class Izin_model extends CI_Model {

    // 1. Yeni izin talebi ekle (Öğrenci için)
    public function talep_olustur($data) {
        return $this->db->insert('izinler', $data);
    }

    // 2. Tüm izinleri çek (Yönetici için)
    public function tum_izinleri_getir() {
        $this->db->order_by('id', 'DESC'); // En yeniler üstte olsun
        return $this->db->get('izinler')->result_array();
    }
    
    // 3. Kendi izinlerini gör (Öğrenci takibi için - Opsiyonel ama gerekli)
    public function ogrenci_izinleri($ogrenci_adi) {
        $this->db->where('ogrenci_ad', $ogrenci_adi);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('izinler')->result_array();
    }

    // 4. İzin durumunu güncelle (Yönetici onay/red için)
    public function durum_guncelle($id, $durum) {
        $this->db->where('id', $id);
        return $this->db->update('izinler', array('durum' => $durum));
    }
    // ID'ye göre kaydı tamamen siler
    public function izin_sil($id) {
        $this->db->where('id', $id);
        return $this->db->delete('izinler');
    }
}
?>