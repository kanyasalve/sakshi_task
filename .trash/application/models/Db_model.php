<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Db_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function select($data, $table, $where = "1=1")
    {
        $this->db->select($data)->from($table)->where($where)->order_by('id', 'DESC')->limit(1);
        $result = $this->db->get()->row();
        return $result ? $result->$data : null;
    }

    public function select_multi($data, $table, $where = "1=1")
    {
        $this->db->select($data)->from($table)->where($where)->order_by('id', 'DESC')->limit(1);
        return $this->db->get()->row();
    }

    public function get_all($table, $where = "1=1", $order_by = "id DESC", $limit = null)
    {
        $this->db->select('*')->from($table)->where($where)->order_by($order_by);
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    public function get_row($table, $where = "1=1")
    {
        return $this->db->where($where)->get($table)->row();
    }

    public function insert($table, $data)
    {
        return $this->db->insert($table, $data) ? true : false;
    }

    public function update($table, $data, $where = "1=1")
    {
        $this->db->where($where);
        return $this->db->update($table, $data) ? true : false;
    }

    public function delete($table, $where)
    {
        $this->db->where($where);
        return $this->db->delete($table) ? true : false;
    }

    public function count_all($table, $where = "1=1")
    {
        $this->db->from($table);
        $this->db->where($where);
        return $this->db->count_all_results();
    }

    public function sum($data, $table, $where = "1=1")
    {
        $this->db->select_sum($data)->where($where)->from($table);
        $result = $this->db->get()->row();
        return $result ? $result->$data : 0;
    }

    public function purchase_mail($email, $order_id, $name)
    {
        $cname        = 'Bapat farms';
        $invoice_link = base_url('home/view_invoice/'.$order_id);
        $track_link   = base_url('home/order_success/'.$order_id);
        $sub = "Order Purchase Successfully";
        $msg = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order Confirmation</title>
        <style>
            body { font-family: Arial, sans-serif; margin:0; padding:0; background-color:#f4f4f4; }
            .container { max-width:600px; margin:20px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);}
            .header { background:#2196F3; color:#fff; padding:20px; text-align:center;}
            .header h1 { margin:0; font-size:24px; }
            .content { padding:20px; }
            .content p { font-size:16px; color:#333; line-height:1.5; }
            .btn { display:inline-block; padding:12px 20px; background:#2196F3; color:#fff; text-decoration:none; border-radius:5px; margin:10px 5px 0 0; }
            .footer { text-align:center; padding:10px; font-size:12px; color:#888; background:#f4f4f4; }
        </style>
        </head>
        <body>
        <div class="container">
            <div class="header">
                <h1>Thank you for your purchase!</h1>
            </div>
            <div class="content">
                <p>Hi '.$name.',</p>
                <p>Your order has been successfully placed. Here are your order details:</p>
                <p>
                    <strong>Order ID:</strong> #'.$order_id.'<br>
                    <strong>Date:</strong> '.date('d M, Y').'
                </p>
                <p>You can view your invoice and track your order using the buttons below:</p>
                <a href="'.$invoice_link.'" class="btn" target="_blank">View Invoice</a>
                <a href="'.$track_link.'" class="btn" target="_blank">Track Order</a>
                <p>We hope you enjoy your purchase!</p>
                <p>Regards,<br><strong>Your '.$cname.' Team</strong></p>
            </div>
            <div class="footer">
                &copy; '.date('Y').' '.$cname.'. All rights reserved.
            </div>
        </div>
        </body>
        </html>
        ';
        
        $this->db_model->send_mail($email, $sub, $msg);
    }
    
    public function welcome_mail($email, $name)
    {
        $cname = 'Bapat farms';
        $this->load->library('email');
        $sub = "Welcome to " . $cname;
    
        $msg = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome Email</title>
        <style>
            body { font-family: Arial, sans-serif; margin:0; padding:0; background-color:#f4f4f4; }
            .container { max-width:600px; margin:20px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);}
            .header { background:#4CAF50; color:#fff; padding:20px; text-align:center;}
            .header h1 { margin:0; font-size:24px; }
            .content { padding:20px; }
            .content p { font-size:16px; color:#333; line-height:1.5; }
            .btn { display:inline-block; padding:12px 20px; background:#4CAF50; color:#fff; text-decoration:none; border-radius:5px; margin-top:10px; }
            .footer { text-align:center; padding:10px; font-size:12px; color:#888; background:#f4f4f4; }
        </style>
        </head>
        <body>
        <div class="container">
            <div class="header">
                <h1>Welcome to '.$cname.'!</h1>
            </div>
            <div class="content">
                <p>Hi '.$name.',</p>
                <p>Thank you for joining <strong>'.$cname.'</strong>. We are thrilled to have you on board!</p>
                <p>Explore our latest products, offers, and enjoy a seamless shopping experience.</p>
                <a href="'.base_url().'" class="btn">Visit Website</a>
                <p>Regards,<br><strong>'.$cname.' Team</strong></p>
            </div>
            <div class="footer">
                &copy; '.date('Y').' '.$cname.'. All rights reserved.
            </div>
        </div>
        </body>
        </html>
        ';
    
        return $this->send_mail($email, $sub, $msg);
    }
    
    public function send_mail($email, $sub, $msg)
    {
        $this->load->library('email');
        $cname = 'Bapat Farms';
        $this->email->from('no-reply@yourdomain.com', $cname);
        $this->email->to($email);
        $this->email->subject($sub);
        $this->email->message($msg);
    
        $status    = 'success';
        $error_msg = null;
    
        if(!$this->email->send()){
            $status = 'failed';
            $error_msg = $this->email->print_debugger(['headers','subject','body']);
        }
    
        $log_data = [
            'recipient' => $email,
            'subject'   => $sub,
            'message'   => $msg,
            'status'    => $status,
            'error_msg' => $error_msg,
            'created_at'=> date('Y-m-d H:i:s')
        ];
    
        $this->db->insert('mail_log', $log_data);
    
        return true;
    }

    public function exists($table, $where = "1=1")
    {
        $this->db->from($table)->where($where)->limit(1);
        return $this->db->count_all_results() > 0;
    }

    public function get_task_menu($role_id)
    {
        $tasks      = $this->select('tasks', 'tbl_roles', array('id' => $role_id));
        $task_array = explode(",", $tasks);
        $this->db->where_in('id', $task_array);
        $this->db->where('status', 1);
        $this->db->where('child_of', null);
        $this->db->order_by('position');
        $query        = $this->db->get('tbl_task_manager');
        $parent_menus = $query->result();

        $menu_data = [];
        foreach ($parent_menus as $menu) {
            $this->db->where_in('id', $task_array);
            $this->db->where('status', 1);
            $this->db->where('child_of', $menu->id);
            $this->db->order_by('position');
            $child_query = $this->db->get('tbl_task_manager');
            $child_menus = $child_query->result();

            $menu_data[] = [
                'parent'   => $menu,
                'children' => $child_menus
            ];
        }
        return $menu_data;
    }
    
    public function upload_file($old_logo = null, $folder = 'uploads/')
    {
        if (!empty($_FILES['logo']['name'])) {
            $config = [
                'upload_path'   => $folder,
                'allowed_types' => '*',
                'max_size'      => 0,
                'file_name'     => time() . '_' . $_FILES['logo']['name']
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('logo')) {
                $upload_data = $this->upload->data();
                $new_logo    = $folder . $upload_data['file_name'];
                if (!empty($old_logo) && file_exists($old_logo)) {
                    unlink($old_logo);
                }
                return $new_logo;
            }
        }
        return null;
    }
    
    public function format_date($datetime){
        if (!$datetime) {
            return null;
        }
        return date('d M Y', strtotime($datetime));
    }

    public function select_all($data, $table, $where = "1=1")
    {
        $this->db->select($data)->from($table)->where($where)->order_by('id', 'DESC');
        $result = $this->db->get()->result();
        return $result;
    }

    public function sendOtpSms($otp, $phone) {
        $fields = array(
            'variables_values' => $otp,
            'route'            => 'otp',
            'numbers'          => $phone,
        );

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL            => "https://www.fast2sms.com/dev/bulkV2",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => "POST",
            CURLOPT_POSTFIELDS     => json_encode($fields),
            CURLOPT_HTTPHEADER     => array(
                "authorization: SmsKey",
                "accept: */*",
                "cache-control: no-cache",
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return array('status' => 'error', 'message' => $err);
        } else {
            return array('status' => 'success', 'message' => 'OTP has been sent successfully to your mobile number.');
        }
    }

    public function send_message($mobile, $message) {
        $api_url  = 'http://195.201.12.47/wapp/api/send';
        $apikey   = '2f40804482b54baf8abd5ca39d18aa34';

        $data = array(
            'apikey' => $apikey,
            'mobile' => $mobile,
            'msg'    => $message 
        );

        $ch = curl_init($api_url);

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        curl_close($ch);
        $response_data = json_decode($response, true);
        
        $data = array(
            'phone'       => $mobile,        
            'msg'         => $message,        
            'status'      => $response_data['status'],        
            'errormsg'    => $response_data['errormsg'],     
            'statuscode'  => $response_data['statuscode'],    
            'requestid'   => $response_data['requestid'],
            'msgcount'    => $response_data['msgcount'],   
            'msgcost'     => $response_data['msgcost'],  
            'created_at'  => date('Y-m-d H:i:s') 
        );
        $this->db->insert('log', $data);
        
        return $response;
    }
    
}

