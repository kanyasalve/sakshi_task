<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Cron extends CI_Controller
{ 

    public function __construct()
    { 
        parent::__construct(); 
    } 
 
    public function index()
    {
        $this->db_model->welcome_mail('aknarwade2@gmail.com', 'Akshay');
    }

}