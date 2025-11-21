<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // insert regitration details in users table.
    public function registerUser($data) {
        return $this->db->insert('users', $data);
    }

    public function loginUser($data)
    {
        // Fetch user by email
        $query = $this->db->get_where('users', ['email' => $data['email']]);

        if ($query->num_rows() == 1) {
            $user = $query->row();

            // Verify hashed password
            if (password_verify($data['password'], $user->password)) {
                return $user; // Correct credentials
            }
        }

        return false; // Invalid credentials
    }

public function getUserByEmail($email)
{
    return $this->db->get_where('users', ['email' => $email])->row();
}

    

   // Insert a single row and return insert ID
    public function insert($table, $data) {
        if ($this->db->insert($table, $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    // Insert multiple rows
    public function insertBatch($table, $data) {
        if ($this->db->insert_batch($table, $data)) {
            return $this->db->affected_rows();
        }
        return false;
    }

    // Get a single row
   public function getRow($table, $select = '*', $where = [])
    {
        $this->db->select($select);
        $this->db->from($table);
        if (!empty($where)) {
            $this->db->where($where);
        }
        $query = $this->db->get();
        return $query->row_array();
    }


    // Get multiple rows
    public function getRows($table) {
        $query = $this->db->get($table);
        if ($query->num_rows() > 0) {
            return $query->result_array(); // ✅ return as array of rows
        } else {
            return [];
        }
    }


    // Update rows based on conditions
    public function update($table, $data, $where)
    {
        if (empty($table) || empty($data) || empty($where)) {
            return false; // Invalid parameters
        }

        $this->db->where($where);
        $this->db->update($table, $data);

        if ($this->db->affected_rows() >= 0) {
            return true;  // Update executed (even if no rows changed)
        } else {
            return false; // Update failed
        }
    }


public function deleteRow($table, $conditions)
{
    if (empty($conditions)) {
        return false; // prevent deleting everything accidentally
    }

    $this->db->where($conditions);
    $result = $this->db->delete($table);

    if ($this->db->affected_rows() > 0) {
        return true;
    } else {
        return false;
    }
}



    // Get total count of rows
    public function getCount($table, $where = []) {
        if (!empty($where)) {
            $this->db->where($where);
        }
        return $this->db->count_all_results($table);
    }

    // Get playlists for a specific user (OBJECTS for frontend)
public function getPlaylistsByUser($user_id)
{
    return $this->db
        ->where('user_id', $user_id)
        ->get('playlists')
        ->result();   // objects
}

// Get playlists for a specific user as ARRAY (for backend tables)
public function getPlaylistsByUserArray($user_id)
{
    return $this->db
        ->where('user_id', $user_id)
        ->get('playlists')
        ->result_array();   // arrays
}
public function getOrCreateLikedPlaylist($user_id)
{
    $this->db->where([
        'user_id' => $user_id,
        'title'   => 'Liked Songs'
    ]);
    $playlist = $this->db->get('playlists')->row();

    if ($playlist) return $playlist->playlist_id;

    // Create if not exists
    $data = [
        'user_id'     => $user_id,
        'title'       => 'Liked Songs',
        'name'        => 'Auto Playlist',
        'description' => 'Your liked songs',
        'img'         => 'uploads/default-liked.png'
    ];
    $this->db->insert('playlists', $data);

    return $this->db->insert_id();
}


}