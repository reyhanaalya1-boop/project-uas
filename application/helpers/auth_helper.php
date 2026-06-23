<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_logged_in()
{
    $CI =& get_instance();
    return $CI->session->userdata('user_id') ? true : false;
}

function cek_login()
{
    $CI =& get_instance();
    if (!$CI->session->userdata('user_id')) {
        redirect('auth/login');
    }
}

function cek_role($roles = array())
{
    $CI =& get_instance();
    $user_role = $CI->session->userdata('role');
    if (!in_array($user_role, $roles)) {
        show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
    }
}

function user()
{
    $CI =& get_instance();
    $user_id = $CI->session->userdata('user_id');
    if ($user_id) {
        return $CI->db->get_where('users', ['id' => $user_id])->row();
    }
    return null;
}
