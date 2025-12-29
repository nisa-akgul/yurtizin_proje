<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ogrenci extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Izin_model');
        $this->load->helper('url');
        $this->load->database();
    }

    public function index() {
        // İzinleri veritabanından çekip sayfaya gönderiyoruz
        $data['gecmis_izinler'] = $this->db->order_by('id', 'DESC')->get('izinler')->result_array(); 
        $this->load->view('ogrenci_paneli', $data);
    }

    public function talep_gonder() {
        // DÜZELTME: 'gidilecek_yer' satırını buradan sildim.
        // Artık sadece Ad, Soyad, TC, Gidiş, Dönüş ve Açıklama alıyoruz.
        $data = array(
            'ad'            => $this->input->post('ad'),
            'soyad'         => $this->input->post('soyad'),
            'tc_no'         => $this->input->post('tc_no'),
            'gidis_tarihi'  => $this->input->post('gidis_tarihi'),
            'donus_tarihi'  => $this->input->post('donus_tarihi'),
            'aciklama'      => $this->input->post('aciklama'),
            'durum'         => 'bekliyor'
        );

        $this->Izin_model->talep_olustur($data);
        
        // İşlem bitince sayfayı yenilemek için yönlendiriyoruz
        redirect('ogrenci/index');
    }
}
?>