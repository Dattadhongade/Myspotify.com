<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BackendController extends CI_Controller 
{

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');  
        $this->load->model('Crud_model');       
    }

    public function register_view() {
        $this->load->view('frontend/register');
    }

    public function login_view() {
        $this->load->view('frontend/login');
    }

    public function main() {
        $this->load->view('backend/admin/header');
        $this->load->view('frontend/test');
    }

    // ================= Refister page controller ======================================//

    public function register() 
    {
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules(
            'email',
            'Email',
            'trim|required|valid_email|is_unique[users.email]',
            array('is_unique' => 'This email address is already exits. Please try another.')
        );

        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('frontend/register');
        } else {

            $data = [
                'first_name' => $this->input->post('first_name'),
                'last_name'  => $this->input->post('last_name'),
                'email'      => $this->input->post('email'),
                'password'   => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
            ];

            if ($this->Crud_model->registerUser($data)) {
                $this->session->set_flashdata('success', 'Registration successful! Please log in.');
                redirect('BackendController/login_view');
            } else {
                $this->session->set_flashdata('error', 'Something went wrong. Try again.');
                redirect('BackendController/register_view');
            }
        }
    }

    // ============================ Login Controller ==============================//

    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->login_view();
        } else {

            $data = [
                'email'    => $this->input->post('email'),
                'password' => $this->input->post('password')
            ]; 
        
            $result = $this->Crud_model->loginUser($data);
            
            if ($result) 
            {
                $role = ($result->id == 1) ? 'admin' : 'user';

                $this->session->set_userdata([
                    'user_id'    => $result->id,
                    'first_name' => $result->first_name,
                    'role'       => $role,
                    'logged_in'  => TRUE,
                    'login_time' => time()   // 🔥 ADDED for 4-month session expiry
                ]);

                redirect('Frontend/index');
            }
            else 
            {
                $this->session->set_flashdata('error', 'Invalid Email or Password');
                redirect('BackendController/login_view');
            }
        }
    }

    // =================================== Log Out Controller===============================//

    public function logout()
    {
        $this->session->set_flashdata('success', 'You have successfully logged out');
        $this->session->sess_destroy(); 
        redirect('Frontend/index','refresh');
    }


    // ===================== Forgot account =========================//

    public function forgot_account_view()
    {
        $this->load->view('frontend/forgot_account');
    }

    public function verify_account()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->forgot_account_view();
        } else {

            $email = $this->input->post('email');
            $user  = $this->Crud_model->getUserByEmail($email);

            if (!$user) {
                $this->session->set_flashdata('error', 'Email not found!');
                redirect('BackendController/forgot_account_view');
            }

            $data['email'] = $email;
            $this->load->view('frontend/reset_account', $data);
        }
    }

    public function save_reset_account()
    {
        $email    = $this->input->post('email');
        $username = $this->input->post('username');
        $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

        $updated = $this->Crud_model->update('users', 
            ['first_name' => $username, 'password' => $password], 
            ['email' => $email]
        );

        if ($updated) {
            $this->session->set_flashdata('success', 'Account updated successfully. Please login.');
            redirect('BackendController/login_view');
        } else {
            $this->session->set_flashdata('error', 'Failed to update account.');
            redirect('BackendController/forgot_account_view');
        }
    }

    // ======================== Playlist CRUD ===============================//

    public function viewPlaylist()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('BackendController/login_view');
        }

        $user_id = $this->session->userdata('user_id');
        $role    = $this->session->userdata('role');

        // 🔥 Only user-specific playlists (admin sees all)
        if ($role === "admin") {
            $data['playlists'] = $this->db->get("playlists")->result_array();
        } else {
            $data['playlists'] = $this->db->where("user_id", $user_id)->get("playlists")->result_array();
        }

        $this->load->view('Backend/layouts/header.php');
        $this->load->view('Backend/layouts/sidebar.php');
        $this->load->view('Backend/playlist/view.php', $data);
    }


    public function createPlaylist()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('BackendController/login_view');
        }

        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('Backend/layouts/header.php');
            $this->load->view('Backend/layouts/sidebar.php');
            $this->load->view('Backend/playlist/create.php');

        } else {

            $user_id = $this->session->userdata('user_id');

            $data = [
                'user_id'     => $user_id,
                'title'       => $this->input->post('title'),
                'name'        => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'img'         => ''
            ];

            $insert_id = $this->Crud_model->insert('playlists', $data);

            if (!empty($_FILES['img']['name'])) {

                $upload_path = './uploads/playlists/';
                if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

                $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
                $img_name = $insert_id . "." . $ext;

                if (move_uploaded_file($_FILES['img']['tmp_name'], $upload_path.$img_name)) {

                    $this->Crud_model->update(
                        'playlists',
                        ['img' => 'uploads/playlists/' . $img_name],
                        ['playlist_id' => $insert_id]
                    );
                }
            }

            $this->session->set_flashdata('success', 'Playlist created!');
            redirect('BackendController/viewPlaylist');
        }
    }

    public function editPlaylist($playlist_id)
    {
        $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $playlist_id]);
        $role     = $this->session->userdata('role');
        $user_id  = $this->session->userdata('user_id');

        if ($role !== "admin" && $playlist['user_id'] != $user_id) {
            redirect("BackendController/viewPlaylist");
        }

        // Original code (unchanged)
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('name', 'Name', 'trim|required');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');

        if ($this->form_validation->run() == FALSE) {

            $data['playlist'] = $playlist;
            $this->load->view('backend/layouts/header');
            $this->load->view('backend/layouts/sidebar');
            $this->load->view('backend/playlist/edit', $data);

        } else {

            $updated_data = [
                'title'       => $this->input->post('title'),
                'name'        => $this->input->post('name'),
                'description' => $this->input->post('description'),
            ];

            if (!empty($_FILES['img']['name'])) {
                $upload_path = './uploads/playlists/';
                $fileInfo    = pathinfo($_FILES['img']['name']);
                $img_name    = $playlist_id . '.' . strtolower($fileInfo['extension']);
                $target_file = $upload_path . $img_name;

                if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
                    $updated_data['img'] = 'uploads/playlists/' . $img_name;
                }
            }

            $updated = $this->Crud_model->update('playlists', $updated_data, ['playlist_id' => $playlist_id]);

            redirect('BackendController/viewPlaylist');
        }
    }


    public function deletePlaylist($playlist_id)
    {
        $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $playlist_id]);
        $role     = $this->session->userdata('role');
        $user_id  = $this->session->userdata('user_id');

        if ($role !== "admin" && $playlist['user_id'] != $user_id) {
            redirect("BackendController/viewPlaylist");
        }

        $deleted = $this->Crud_model->deleteRow('playlists', ['playlist_id' => $playlist_id]);

        redirect('BackendController/viewPlaylist');
    }



    // ======================== SONG CRUD ====================================//

    public function viewSongs()
    {
        $this->load->database();
        $this->load->model('Crud_model');

        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        $this->db->select('songs.*, playlists.title AS playlist_name, playlists.img AS playlist_img');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');

        if ($role !== "admin") {
            $this->db->where('playlists.user_id', $user_id);
        }

        $this->db->order_by('songs.song_id', 'DESC');
        $data['songs'] = $this->db->get()->result_array();

        $this->load->view('backend/layouts/header');
        $this->load->view('backend/layouts/sidebar');
        $this->load->view('backend/songs/view', $data);
    }



 public function addSongs()
{
    $this->load->model('Crud_model');
    $this->load->helper(['form', 'url']);
    $this->load->library(['form_validation', 'session', 'upload']);

    // 🔥 Load only logged-in user's playlists
    $user_id = $this->session->userdata('user_id');

    $data['playlists'] = $this->db
        ->where('user_id', $user_id)
        ->get('playlists')
        ->result_array();

    $data['error'] = '';

    // Check if form is submitted
    if ($this->input->server('REQUEST_METHOD') === 'POST') {

        // Validation rules
        $this->form_validation->set_rules('playlist_id', 'Playlist', 'required');
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('name', 'Artist Name', 'required|trim');
        $this->form_validation->set_rules('moviename', 'Movie Name', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() === TRUE) {

            // Handle file upload
            if (!empty($_FILES['audio']['name'])) {

                $config = [
                    'upload_path'   => FCPATH . 'uploads/songs/',
                    'allowed_types' => 'mp3|wav|ogg',
                    'max_size'      => 20000,
                    'encrypt_name'  => TRUE,
                ];

                $this->upload->initialize($config);

                if ($this->upload->do_upload('audio')) {

                    $uploadData = $this->upload->data();
                    $audioFile  = 'uploads/songs/' . $uploadData['file_name'];

                    $songData = [
                        'playlist_id' => $this->input->post('playlist_id'),
                        'title'       => $this->input->post('title'),
                        'artist'      => $this->input->post('name'),
                        'moviename'   => $this->input->post('moviename'),
                        'audio'       => $audioFile,
                        'description' => $this->input->post('description'),
                    ];

                    $insert_id = $this->Crud_model->insert('songs', $songData);

                    if ($insert_id) {
                        $this->session->set_flashdata('success', 'Song uploaded successfully!');
                        redirect('BackendController/viewSongs');
                    } else {
                        $db_error = $this->db->error();
                        $data['error'] = '<div class="alert alert-danger">Database Error: ' . $db_error['message'] . '</div>';
                    }

                } else {
                    $data['error'] = '<div class="alert alert-danger">' . $this->upload->display_errors('', '') . '</div>';
                }

            } else {
                $data['error'] = '<div class="alert alert-danger">Please select an audio file.</div>';
            }

        } else {
            $data['error'] = '<div class="alert alert-danger">' . validation_errors() . '</div>';
        }
    }

    $this->load->view('backend/layouts/header');
    $this->load->view('backend/layouts/sidebar');
    $this->load->view('backend/songs/add', $data);
}




    public function editSongs($song_id)
    {
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Crud_model');
        $this->load->helper(['url', 'form']);

        $song = $this->Crud_model->getRow('songs', '*', ['song_id' => $song_id]);
        $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $song['playlist_id']]);

        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        if ($role !== "admin" && $playlist['user_id'] != $user_id) {
            redirect("BackendController/viewSongs");
        }

       // Fetch playlists for dropdown
        $user_id = $this->session->userdata('user_id');

        $data['playlists'] = $this->db
            ->where('user_id', $user_id)
            ->get('playlists')
            ->result_array();


        // Form validation
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('name', 'Artist Name', 'trim|required');
        $this->form_validation->set_rules('moviename', 'Movie Name', 'trim|required');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        $this->form_validation->set_rules('playlist_id', 'Playlist', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['song'] = $song;
            $this->load->view('backend/layouts/header');
            $this->load->view('backend/layouts/sidebar');
            $this->load->view('backend/songs/edit', $data);
    
        } else {
            // Prepare updated data
            $updated_data = [
                'title'       => $this->input->post('title'),
                'artist'      => $this->input->post('name'),
                'moviename'   => $this->input->post('moviename'),
                'description' => $this->input->post('description'),
                'playlist_id' => $this->input->post('playlist_id')
            ];

            // Audio Upload (optional)
            if (!empty($_FILES['audio']['name'])) {
                $upload_path = './uploads/songs/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }

                $fileInfo = pathinfo($_FILES['audio']['name']);
                $audio_name = bin2hex(random_bytes(8)) . '.' . strtolower($fileInfo['extension']);
                $target_file = $upload_path . $audio_name;

                if (move_uploaded_file($_FILES['audio']['tmp_name'], $target_file)) {
                    $updated_data['audio'] = 'uploads/songs/' . $audio_name;
                }
            }

            // Update DB
            $updated = $this->Crud_model->update('songs', $updated_data, ['song_id' => $song_id]);

            if ($updated) {
                $this->session->set_flashdata('success', 'Song updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update song. Please try again.');
            }

            redirect('BackendController/viewSongs');
        }
    
    }



    public function deleteSong($song_id)
    {
        $this->load->model('Crud_model');
        $this->load->library('session');

        $song = $this->Crud_model->getRow('songs', '*', ['song_id' => $song_id]);
        $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $song['playlist_id']]);

        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        if ($role !== "admin" && $playlist['user_id'] != $user_id) {
            redirect("BackendController/viewSongs");
        }

       // 1. Fetch song to get audio file path
        $song = $this->Crud_model->getRow('songs', '*', ['song_id' => $song_id]);

        if (!$song) {
            $this->session->set_flashdata('error', 'Song not found!');
            redirect('BackendController/viewSongs');
        }

        // 2. Delete audio file from server if exists
        if (!empty($song['audio']) && file_exists(FCPATH . $song['audio'])) {
            unlink(FCPATH . $song['audio']);
        }

        // 3. Delete song from database
        $deleted = $this->Crud_model->deleteRow('songs', ['song_id' => $song_id]);

        // 4. Set flash message
        if ($deleted) {
            $this->session->set_flashdata('success', 'Song deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete song. Check database constraints.');
        }

        // 5. Redirect to songs list
        redirect('BackendController/viewSongs');
    }



    // ======================= Personalized JSON APIs ========================//

    public function getSongsByPlaylist($playlist_id)
    {
        $role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        $this->db->select('songs.song_id, songs.title, songs.artist, songs.audio, playlists.img as playlist_img');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');

        if ($role !== "admin") {
            $this->db->where('playlists.user_id', $user_id);
        }

        $this->db->where('songs.playlist_id', $playlist_id);

        echo json_encode($this->db->get()->result_array());
    }


    public function searchSongs()
    {
        if (!$this->session->userdata('logged_in')) {
            echo json_encode([]);
            return;
        }

        $keyword = $this->input->get('q', TRUE);
        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        $this->db->select('songs.song_id, songs.title, songs.artist, songs.audio, songs.moviename,
                        songs.description, playlists.img as playlist_img');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');

        // Restrict non-admin users
        if ($role !== "admin") {
            $this->db->where('playlists.user_id', $user_id);
        }

        // Apply search filters
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('songs.title', $keyword);
            $this->db->or_like('songs.artist', $keyword);
            $this->db->or_like('songs.moviename', $keyword);
            $this->db->or_like('songs.description', $keyword);
            $this->db->group_end();
        }

        $query = $this->db->get();

        header('Content-Type: application/json');
        echo json_encode($query->result());
    }


    public function getAllSongs()
    {
        $role    = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        $this->db->select('songs.*, playlists.img as playlist_img, playlists.title as playlist_name');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');

        if ($role !== "admin") {
            $this->db->where('playlists.user_id', $user_id);
        }

        $this->db->order_by('songs.song_id', 'ASC');

        echo json_encode($this->db->get()->result());
    }


    public function likeSong()
    {
        $song_id = $this->input->post('song_id');
        $user_id = $this->session->userdata('user_id');

        if (!$song_id || !$user_id) {
            echo json_encode(['status' => false, 'msg' => 'Invalid request']);
            return;
        }

        // Liked playlist ID (same as Step 1)
        $liked_playlist = 9999;

        // Already liked?
        $exists = $this->db->get_where('liked_songs', [
            'user_id' => $user_id,
            'song_id' => $song_id
        ])->row();

        if ($exists) {
            // Remove from liked
            $this->db->delete('liked_songs', ['id' => $exists->id]);
            echo json_encode(['status' => true, 'liked' => false]);
            return;
        }

        // Add new liked record
        $this->db->insert('liked_songs', [
            'user_id' => $user_id,
            'song_id' => $song_id,
            'playlist_id' => $liked_playlist
        ]);

        echo json_encode(['status' => true, 'liked' => true]);
    }

    public function addToLiked($song_id)
    {
        $user_id = $this->session->userdata('user_id');

        if (!$user_id) {
            echo json_encode(['status' => false, 'msg' => 'Login required']);
            return;
        }

        // Get or create Liked Songs playlist
        $liked_playlist_id = $this->Crud_model->getOrCreateLikedPlaylist($user_id);

        // Check if this song is already inside the liked playlist
        $exists = $this->db
            ->where('playlist_id', $liked_playlist_id)
            ->where('song_id', $song_id)
            ->get('liked_songs')
            ->row();

        if ($exists) {
            echo json_encode(['status' => true, 'msg' => 'Already liked']);
            return;
        }

        // Insert into liked_songs table
        $this->db->insert('liked_songs', [
            'user_id'     => $user_id,
            'playlist_id' => $liked_playlist_id,
            'song_id'     => $song_id
        ]);

        echo json_encode(['status' => true, 'msg' => 'Song added to liked']);
    }

    public function getLikedSongs($playlist_id)
    {
        $user_id = $this->session->userdata('user_id');

        $this->db->select('songs.song_id, songs.title, songs.artist, songs.audio, playlists.img as playlist_img');
        $this->db->from('liked_songs');
        $this->db->join('songs', 'liked_songs.song_id = songs.song_id');
        $this->db->join('playlists', 'liked_songs.playlist_id = playlists.playlist_id', 'left');
        $this->db->where('liked_songs.user_id', $user_id);
        $this->db->where('liked_songs.playlist_id', $playlist_id);

        echo json_encode($this->db->get()->result_array());
    }

    public function toggleLike()
    {
        $song_id = $this->input->post('song_id');
        $user_id = $this->session->userdata('user_id');

        if (!$song_id || !$user_id) {
            echo json_encode(['status' => false]); 
            return;
        }

        // Get or create liked playlist
        $liked_playlist_id = $this->Crud_model->getOrCreateLikedPlaylist($user_id);

        // Check if already liked
        $exists = $this->db
            ->where('user_id', $user_id)
            ->where('playlist_id', $liked_playlist_id)
            ->where('song_id', $song_id)
            ->get('liked_songs')
            ->row();

        if ($exists) {
            // Unlike → delete
            $this->db->delete('liked_songs', [
                'user_id' => $user_id,
                'playlist_id' => $liked_playlist_id,
                'song_id' => $song_id
            ]);
            echo json_encode(['status' => true, 'liked' => false]);
        } 
        else {
            // Like → insert
            $this->db->insert('liked_songs', [
                'user_id' => $user_id,
                'playlist_id' => $liked_playlist_id,
                'song_id' => $song_id
            ]);
            echo json_encode(['status' => true, 'liked' => true]);
        }
    }

}
