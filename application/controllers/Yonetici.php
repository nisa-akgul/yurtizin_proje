<?php
class Yonetici extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Izin_model');
        $this->load->helper('url');
    }

    public function index() {
        // Tüm izinleri çek ve view'e gönder
        $data['tum_izinler'] = $this->Izin_model->tum_izinleri_getir();
        $this->load->view('yonetici_paneli', $data);
    }

    // Onaylama işlemi
    public function onayla($id) {
        $this->Izin_model->durum_guncelle($id, 'onaylandi');
        redirect('yonetici/index');
    }

    // Reddetme işlemi
    public function reddet($id) {
        $this->Izin_model->durum_guncelle($id, 'reddedildi');
        redirect('yonetici/index');
    }
    // Silme işlemini tetikler
    public function sil($id) {
        // Modele gidip silme işlemini yaptır
        $this->Izin_model->izin_sil($id);
        
        // İşlem bitince listeye geri dön
        redirect('yonetici/index');
    }
}
?>