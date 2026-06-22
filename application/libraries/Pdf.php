x`<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf {
    private $dompdf;
    
    public function __construct() {
        $options = new Options();
        $options->set('defaultFont', 'Courier');
        $this->dompdf = new Dompdf($options);
    }
    
    public function setPaper($size, $orientation) {
        $this->dompdf->setPaper($size, $orientation);
    }
    
    public function loadHtml($html) {
        $this->dompdf->loadHtml($html);
    }
    
    public function render() {
        $this->dompdf->render();
    }
    
    public function stream($filename, $attachment) {
        $this->dompdf->stream($filename, $attachment);
    }
}