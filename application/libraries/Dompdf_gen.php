<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;

class Dompdf_gen
{
    protected $dompdf;

    public function __construct()
    {
        $this->dompdf = new Dompdf();
        $this->dompdf->set_option('defaultFont', 'Arial');
        $this->dompdf->set_option('isRemoteEnabled', TRUE);
    }

    public function load_view($view, $data = array())
    {
        $CI =& get_instance();
        $html = $CI->load->view($view, $data, TRUE);
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        return $this->dompdf;
    }

    public function stream($filename = 'document.pdf')
    {
        $this->dompdf->stream($filename, array('Attachment' => 0));
    }

    public function download($filename = 'document.pdf')
    {
        $this->dompdf->stream($filename, array('Attachment' => 1));
    }

    public function output()
    {
        return $this->dompdf->output();
    }
}
