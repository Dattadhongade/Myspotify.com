<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Frontend extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Crud_model');
        $this->load->library('session');
    }

    // ============================================================
    // Force login + Session Expiry Check (4 Months)
    // ============================================================

    private function require_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('BackendController/login_view');
            exit;
        }

        // 🔥 Auto logout after 4 months (≈ 120 days)
        $four_months = 60 * 60 * 24 * 120;

        if (time() - $this->session->userdata('login_time') > $four_months) 
        {
            $this->session->sess_destroy();
            redirect('BackendController/login_view');
            exit;
        }
    }

    // ============================================================
    // HOME PAGE – Personalized
    // ============================================================

    public function index()
    {
        $this->require_login();

        $user_id = $this->session->userdata('user_id');
        $role    = $this->session->userdata('role');

        // 🔥 Admin sees ALL playlists
        if ($role === "admin") {
            $data['playlists'] = $this->db->get("playlists")->result();
        } 
        else {
            // 🔥 Logged-in user sees only their playlists
            $data['playlists'] = $this->Crud_model->getPlaylistsByUser($user_id);
        }

		$user_id = $this->session->userdata('user_id');
		$data['liked_playlist_id'] = $this->Crud_model->getOrCreateLikedPlaylist($user_id);

        // Load Views with user data
        $this->load->view('frontend/layout/header.php', $data);
        $this->load->view('frontend/home.php', $data);
    }

    // ============================================================
    // Songs Page (Backend View)
    // ============================================================

    public function viewSongs()
    {
        $this->require_login();

        $this->load->view('backend/layouts/header');
        $this->load->view('backend/layouts/sidebar');
        $this->load->view('backend/songs/view');
    }

}
