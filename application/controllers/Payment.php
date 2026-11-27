<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    private $encryption_key = "1410270515405001";
    private $merchant_id = "141540";

    public function index() {
        $this->load->view('payment_view');
    }

    public function process_payment() 
    {
        $reference_no = "8001";
        $submerchant_id = "1234";
        $pg_amount = "100";
        $mobile_no = "9876543212";
        $amount2 = "100";
        $return_url = "https://shopno.in/insuraa/payment/return";

        // Constructing the URL parameters
        $mandatory_fields = "$reference_no|$submerchant_id|$pg_amount";
        $optional_fields = "$mobile_no|$amount2";

        // Encrypting the fields
        $encrypted_mandatory = $this->encryptAES($mandatory_fields);
        $encrypted_optional = $this->encryptAES($optional_fields);
        $encrypted_reference_no = $this->encryptAES($reference_no);
        $encrypted_submerchant_id = $this->encryptAES($submerchant_id);
        $encrypted_transaction_amount = $this->encryptAES($pg_amount);
        $encrypted_return_url = $this->encryptAES($return_url);

        // Final Payment URL
        $payment_url = "https://eazypay.icicibank.com/EazyPG?merchantid={$this->merchant_id}".
            "&mandatoryfields=" . urlencode($encrypted_mandatory) .
            "&optionalfields=" . urlencode($encrypted_optional) .
            "&returnurl=" . urlencode($encrypted_return_url) .
            "&ReferenceNo=" . urlencode($encrypted_reference_no) .
            "&submerchantid=" . urlencode($encrypted_submerchant_id) .
            "&transactionamount=" . urlencode($encrypted_transaction_amount) .
            "&paymode=" . urlencode($this->encryptAES('9'));

        // Redirecting to payment page
        redirect($payment_url);
    }

    private function encryptAES($data) {
        $cipher = "AES-128-CBC";
        $iv = substr($this->encryption_key, 0, 16); // 16-byte IV
        return base64_encode(openssl_encrypt($data, $cipher, $this->encryption_key, OPENSSL_RAW_DATA, $iv));
    }
    
    public function return() {
        pr($_POST);
        pr($_GET);
    }
    
}
