<?php
/**
 * VNPay Helper Class
 * Xử lý checksum và tạo URL thanh toán VNPay
 */
class VnpayHelper
{
    // Thông tin cấu hình VNPay
    private $vnp_TmnCode = "GO7OHQFB"; // Terminal ID
    private $vnp_HashSecret = "SGBMNG4ESY98MTMZYN3I75YEMEKM9MV6"; // Secret Key
    private $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html"; // URL thanh toán TEST
    private $vnp_ReturnUrl; // URL callback sau khi thanh toán

    public function __construct($returnUrl = '')
    {
        $this->vnp_ReturnUrl = $returnUrl;
    }

    /**
     * Tạo URL thanh toán VNPay
     * 
     * @param array $params Các tham số thanh toán
     * @return string URL thanh toán VNPay
     */
    public function createPaymentUrl($params)
    {
        // Các tham số bắt buộc
        $vnp_Params = array();
        $vnp_Params['vnp_Version'] = '2.1.0';
        $vnp_Params['vnp_Command'] = 'pay';
        $vnp_Params['vnp_TmnCode'] = $this->vnp_TmnCode;
        $vnp_Params['vnp_Amount'] = $params['amount'] * 100; // VNPay yêu cầu số tiền nhân 100
        $vnp_Params['vnp_CurrCode'] = 'VND';
        $vnp_Params['vnp_TxnRef'] = $params['order_id']; // Mã đơn hàng
        $vnp_Params['vnp_OrderInfo'] = $params['order_info']; // Thông tin đơn hàng
        $vnp_Params['vnp_OrderType'] = $params['order_type'] ?? 'other';
        $vnp_Params['vnp_Locale'] = $params['locale'] ?? 'vn';
        $vnp_Params['vnp_ReturnUrl'] = $this->vnp_ReturnUrl;
        $vnp_Params['vnp_IpAddr'] = $this->getIpAddress();
        $vnp_Params['vnp_CreateDate'] = date('YmdHis');

        // Thêm các tham số tùy chọn
        if (isset($params['bank_code']) && $params['bank_code'] != '') {
            $vnp_Params['vnp_BankCode'] = $params['bank_code'];
        }

        // Sắp xếp lại các tham số theo thứ tự alphabet
        ksort($vnp_Params);

        // Tạo query string
        $query = '';
        $i = 0;
        $hashdata = '';
        foreach ($vnp_Params as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        // Tạo checksum
        $vnp_SecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        $vnp_Params['vnp_SecureHash'] = $vnp_SecureHash;
        $query .= 'vnp_SecureHash=' . $vnp_SecureHash;

        // Tạo URL thanh toán
        $paymentUrl = $this->vnp_Url . "?" . $query;

        return $paymentUrl;
    }

    /**
     * Xác thực checksum từ VNPay callback
     * 
     * @param array $params Các tham số từ VNPay callback
     * @return bool True nếu checksum hợp lệ, False nếu không hợp lệ
     */
    public function validateSignature($params)
    {
        $vnp_SecureHash = $params['vnp_SecureHash'] ?? '';
        unset($params['vnp_SecureHash']);

        // Sắp xếp lại các tham số
        ksort($params);

        // Tạo hashdata
        $hashdata = '';
        $i = 0;
        foreach ($params as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        // Tạo checksum
        $secureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);

        // So sánh checksum
        return $secureHash === $vnp_SecureHash;
    }

    /**
     * Lấy địa chỉ IP của client
     * 
     * @return string Địa chỉ IP
     */
    private function getIpAddress()
    {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } else if (isset($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = 'UNKNOWN';
        }
        return $ipaddress;
    }

    /**
     * Lấy thông tin response code từ VNPay
     * 
     * @param string $responseCode Mã response từ VNPay
     * @return array Thông tin response
     */
    public function getResponseMessage($responseCode)
    {
        $responseMessages = [
            '00' => 'Giao dịch thành công',
            '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
            '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking',
            '10' => 'Xác thực thông tin thẻ/tài khoản không đúng. Quá 3 lần nhập sai',
            '11' => 'Đã hết hạn chờ thanh toán. Xin vui lòng thực hiện lại giao dịch',
            '12' => 'Thẻ/Tài khoản bị khóa',
            '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP). Quá 3 lần nhập sai',
            '51' => 'Tài khoản không đủ số dư để thực hiện giao dịch',
            '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày',
            '75' => 'Ngân hàng thanh toán đang bảo trì',
            '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định',
            '99' => 'Lỗi không xác định',
        ];

        return [
            'code' => $responseCode,
            'message' => $responseMessages[$responseCode] ?? 'Lỗi không xác định',
            'success' => $responseCode === '00'
        ];
    }
}


