<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        header("Access-Control-Allow-Origin: *"); 
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        $this->load->library('email'); 
    }

    public function send_mail()
    {
        $name    = $this->input->post('name', TRUE) ?? 'Sak';
        $email   = $this->input->post('email', TRUE) ?? '@';
        $course  = $this->input->post('course', TRUE) ?? '..';
        $message = $this->input->post('message', TRUE) ?? '....';
    
        if(empty($name) || empty($email) || empty($course) || empty($message)){
            echo json_encode([
                'status' => 'error',
                'message' => 'All fields are required.'
            ]);
            return;
        }
    
        $to      = "upliftencareerkraft@gmail.com";
        $subject = "New Course Inquiry from {$name}";
    
        $mailBody = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin:auto; border:1px solid #ddd; border-radius:8px; overflow:hidden;'>
                <div style='background:#007bff; padding:15px; color:#fff; text-align:center;'>
                    <h2 style='margin:0;'>New Course Inquiry</h2>
                </div>
                <div style='padding:20px;'>
                    <p style='font-size:16px; margin-bottom:10px;'>You have received a new inquiry from your website.</p>
                    <table style='width:100%; border-collapse:collapse;'>
                        <tr>
                            <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Name</td>
                            <td style='padding:8px; border:1px solid #eee;'>{$name}</td>
                        </tr>
                        <tr>
                            <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Email</td>
                            <td style='padding:8px; border:1px solid #eee;'>{$email}</td>
                        </tr>
                        <tr>
                            <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Course</td>
                            <td style='padding:8px; border:1px solid #eee;'>{$course}</td>
                        </tr>
                        <tr>
                            <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Message</td>
                            <td style='padding:8px; border:1px solid #eee;'>{$message}</td>
                        </tr>
                    </table>
                    <p style='margin-top:20px; font-size:13px; color:#777;'>This message was sent via your website contact form.</p>
                </div>
            </div>
        ";
    
        $this->email->from("no-reply@" . $_SERVER['SERVER_NAME'], "Website Contact");
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($mailBody);
    
        if($this->email->send()){
            echo json_encode([
                'status'  => 'success',
                'message' => 'Enquiry submitted successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => $this->email->print_debugger(['headers'])
            ]);
        }
    }
    
public function send_amrai_resort_mail()
{
    $this->load->library('email');

    $config = [
        'protocol'    => 'smtp',
        'smtp_host'   => 'smtp.gmail.com', 
        'smtp_user'   => 'narwadeakshay22@gmail.com',
        'smtp_pass'   => 'clqq illu nyjb honz',
        'smtp_port'   => 465,
        'smtp_crypto' => 'ssl', 
        'mailtype'    => 'html',
        'charset'     => 'utf-8',
        'newline'     => "\r\n",
        'wordwrap'    => TRUE
    ];

    $this->email->initialize($config);

    $name = $this->input->post('name', TRUE) ?? 'test';
    $mob  = $this->input->post('mobile', TRUE) ?? '';

    if (empty($name) || empty($mob)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'All fields are required.'
        ]);
        return;
    }

    $to      = "amrai.resort111@gmail.com";
    $subject = "New Enquiry from {$name}";

    $mailBody = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin:auto; border:1px solid #ddd; border-radius:8px; overflow:hidden;'>
            <div style='background:#007bff; padding:15px; color:#fff; text-align:center;'>
                <h2 style='margin:0;'>New Enquiry</h2>
            </div>
            <div style='padding:20px;'>
                <p style='font-size:16px; margin-bottom:10px;'>You have received a new inquiry from your website.</p>
                <table style='width:100%; border-collapse:collapse;'>
                    <tr>
                        <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Name</td>
                        <td style='padding:8px; border:1px solid #eee;'>{$name}</td>
                    </tr>
                    <tr>
                        <td style='padding:8px; border:1px solid #eee; font-weight:bold;'>Mobile</td>
                        <td style='padding:8px; border:1px solid #eee;'>{$mob}</td>
                    </tr>
                </table>
                <p style='margin-top:20px; font-size:13px; color:#777;'>This message was sent via your website contact form.</p>
            </div>
        </div>
    ";

    $this->email->from("no-reply@" . $_SERVER['SERVER_NAME'], "Website Contact");
    $this->email->to($to);
    $this->email->subject($subject);
    $this->email->message($mailBody);

    if ($this->email->send()) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Enquiry submitted successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => $this->email->print_debugger(['headers'])
        ]);
    }
}

}
