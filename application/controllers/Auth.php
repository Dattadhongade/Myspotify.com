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
        // Validation rules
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
            // Prepare user data
            $data = [
                'first_name' => $this->input->post('first_name'),
                'last_name'  => $this->input->post('last_name'),
                'email'      => $this->input->post('email'),
                'password'   => password_hash($this->input->post('password'), PASSWORD_BCRYPT) // Secure password
            ];

            // Insert user using model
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
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password')
            ]; 
        
            $result = $this->Crud_model->loginUser($data);
            
            if ($result) 
            {
                // Check if user is admin or normal user
                $role = ($result->id == 1) ? 'admin' : 'user';

                // Store user info in session
                $this->session->set_userdata([
                    'user_id' => $result->id,
                    'first_name' => $result->first_name,
                    'role' => $role,
                    'logged_in' => TRUE // ✅ FIXED
                ]);

                $this->session->set_flashdata('success', 'Login successful!');
                redirect('Frontend/index');
            } 
            else 
            {
                $this->session->set_flashdata('error', 'Invalid Email or Password');
                $this->session->set_flashdata('alert_color','alert-danger');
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

// =====================================================================================//
    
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

// =========================== Crud Controlles ==============================//

// =============== View controller for playlist ===========================//
public function viewPlaylist()
{
    if (!$this->session->userdata('logged_in')) {
        redirect('BackendController/login_view');
        exit;
    }

    $user_id = $this->session->userdata('user_id');

    $data['playlists'] = $this->db
        ->where("user_id", $user_id)
        ->get("playlists")
        ->result_array();   // ARRAY for backend view

    $this->load->view('Backend/layouts/header.php');
    $this->load->view('Backend/layouts/sidebar.php');
    $this->load->view('Backend/playlist/view.php', $data);
}


// =============== View controller ===========================//

// =============== Create controller for playlist ===========================//

public function createPlaylist()
{
    // User must be logged in
    if (!$this->session->userdata('logged_in')) {
        redirect('BackendController/login_view');
        exit;
    }

    $this->load->library('form_validation');

    $this->form_validation->set_rules('title', 'Title', 'required');
    $this->form_validation->set_rules('name', 'Name', 'required');
    $this->form_validation->set_rules('description', 'Description', 'required');

    if ($this->form_validation->run() == FALSE) {

        $this->load->view('Backend/layouts/header.php');
        $this->load->view('Backend/layouts/sidebar.php');
        $this->load->view('Backend/playlist/create.php');

    } else {

        // Logged in user id
        $user_id = $this->session->userdata('user_id');

        // Data to insert
        $data = [
            'user_id'     => $user_id,  // 🔥 REQUIRED or insert will fail
            'title'       => $this->input->post('title'),
            'name'        => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'img'         => ''
        ];

        // Insert into database
        $insert_id = $this->Crud_model->insert('playlists', $data);

        // If not created → show error
        if (!$insert_id) {
            echo "<h2>Database Error:</h2>";
            print_r($this->db->error());
            exit;
        }

        // Upload image if selected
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


// =============== Create controller for playlist ===========================//


// ======================= Edit  controller for playlist ===========================//

    public function editPlaylist($playlist_id)
    {
        
        $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $playlist_id]);

        if (!$playlist) {
            $this->session->set_flashdata('error', 'Playlist not found!');
            redirect('BackendController/viewPlaylist');
        }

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

            // Image Upload
            if (!empty($_FILES['img']['name'])) {
                $upload_path = './uploads/playlists/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }
                $fileInfo = pathinfo($_FILES['img']['name']);
                $img_name = $playlist_id . '.' . strtolower($fileInfo['extension']);
                $target_file = $upload_path . $img_name;

                if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
                    $updated_data['img'] = 'uploads/playlists/' . $img_name;
                }
            }

            $updated = $this->Crud_model->update('playlists', $updated_data, ['playlist_id' => $playlist_id]);

            if ($updated) {
                $this->session->set_flashdata('success', '<h4>Playlist updated successfully!</h4>');
            } else {
                $this->session->set_flashdata('error', '<h4>Failed to update playlist. Please try again.</h4>');
            }
            redirect('BackendController/viewPlaylist');
        }
    }

// ======================= Delete controller for playlist ===========================//    
    public function deletePlaylist($playlist_id)
    {


        $deleted = $this->Crud_model->deleteRow('playlists', ['playlist_id' => $playlist_id]);

        
        // // 2. Validate playlist ID
        // if (!$playlist_id) {
        //     $this->session->set_flashdata('error', 'Invalid playlist ID');
        //     redirect('BackendController/viewPlaylist');
        // }

        // // 3. Check if playlist exists
        // $playlist = $this->Crud_model->getRow('playlists', '*', ['playlist_id' => $playlist_id]);
        // if (!$playlist) {
        //     $this->session->set_flashdata('error', 'Playlist not found!');
        //     redirect('BackendController/viewPlaylist');
        // }

        //  Set flash message
        if ($deleted) {
            $this->session->set_flashdata('success', '<h4>Playlist deleted successfully!</h4>');
        } else {
            $this->session->set_flashdata('error', '<h4>Failed to delete playlist. Check for database constraints.</h4>');
        }

        //  Redirect to view
        redirect('BackendController/viewPlaylist');
    }

// =============== View controller for playlist ===========================//
    // public function viewSongs(){
    //     $data['playlists'] = $this->Crud_model->getRows('playlists');
    //     $this->load->view('backend/layouts/header.php');
    //     $this->load->view('backend/layouts/sidebar.php');
    //     $this->load->view('backend/songs/view.php',$data);
    // }
// =============== View controller ===========================//


// =============== View Songs ===========================//
    public function viewSongs()
    {
        $this->load->database();
        $this->load->model('Crud_model');

        $this->db->select('
            songs.*, 
            playlists.title AS playlist_name, 
            playlists.img AS playlist_img
        ');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');
        $this->db->order_by('songs.song_id', 'DESC');
        $query = $this->db->get();

        $data['songs'] = $query->result_array();

        $this->load->view('backend/layouts/header');
        $this->load->view('backend/layouts/sidebar');
        $this->load->view('backend/songs/view', $data);
    }


    public function addSongs()
    {
        $this->load->model('Crud_model');
        $this->load->helper(['form', 'url']);
        $this->load->library(['form_validation', 'session', 'upload']);

        $data['playlists'] = $this->Crud_model->getRows('playlists');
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
                        'max_size'      => 20000, // 20MB
                        'encrypt_name'  => TRUE,
                    ];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('audio')) {

                        // File uploaded successfully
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

                        // Insert record
                        $insert_id = $this->Crud_model->insert('songs', $songData);

                        if ($insert_id) {
                            $this->session->set_flashdata('success', 'Song uploaded successfully!');
                            redirect('BackendController/viewSongs');
                        } else {
                            $db_error = $this->db->error();
                            $data['error'] = '<div class="alert alert-danger">Database Error: ' . $db_error['message'] . '</div>';
                        }

                    } else {
                        // Upload failed
                        $data['error'] = '<div class="alert alert-danger">' . $this->upload->display_errors('', '') . '</div>';
                    }

                } else {
                    $data['error'] = '<div class="alert alert-danger">Please select an audio file (mp3, wav, or ogg).</div>';
                }

            } else {
                $data['error'] = '<div class="alert alert-danger">' . validation_errors() . '</div>';
            }
        }

        // Load views (even if validation fails)
        $this->load->view('backend/layouts/header');
        $this->load->view('backend/layouts/sidebar');
        $this->load->view('backend/songs/add', $data);
        
    }


// ======================= Edit  controller for songs ===========================//
    public function editSongs($song_id)
    {
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Crud_model');
        $this->load->helper(['url', 'form']);

        // Fetch the song
        $song = $this->Crud_model->getRow('songs', '*', ['song_id' => $song_id]);

        if (!$song) {
            $this->session->set_flashdata('error', 'Song not found!');
            redirect('BackendController/viewSongs');
        }

        // Fetch playlists for dropdown
        $data['playlists'] = $this->Crud_model->getRows('playlists');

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


// ======================= Delete controller for songs ===========================//
// Delete Song Controller
    public function deleteSong($song_id)
    {
        $this->load->model('Crud_model');
        $this->load->library('session');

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

// =======================Get songs fro playlist ===========================// 
    public function getSongsByPlaylist($playlist_id)
    {
        $this->load->model('Crud_model');

        $this->db->select('songs.song_id, songs.title, songs.artist, songs.audio, playlists.img as playlist_img');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');
        $this->db->where('songs.playlist_id', $playlist_id);
        $query = $this->db->get();

        header('Content-Type: application/json');
        echo json_encode($query->result_array());
    }
// ======================= Search songs  ===========================//
    public function searchSongs()
    {
        $keyword = $this->input->get('q', TRUE);

        $this->db->select('songs.*, playlists.img as playlist_img');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');

        if (!empty($keyword)) {
            $this->db->group_start()
                    ->like('songs.title', $keyword)
                    ->or_like('songs.artist', $keyword)
                    ->or_like('songs.moviename', $keyword)
                    ->or_like('songs.description', $keyword)
                    ->group_end();
        }

        $query = $this->db->get();
        echo json_encode($query->result_array());
    }
// ======================= Get all Songs and sequence   ===========================//
    public function getAllSongs()
    {
        $this->db->select('songs.*, playlists.img as playlist_img, playlists.title as playlist_name');
        $this->db->from('songs');
        $this->db->join('playlists', 'songs.playlist_id = playlists.playlist_id', 'left');
        
        //  FIX: Keep order consistent (oldest → newest)
        $this->db->order_by('songs.song_id', 'ASC');  

        $query = $this->db->get();
        echo json_encode($query->result_array());
    }


// =======================Costomized App  ===========================//


}
