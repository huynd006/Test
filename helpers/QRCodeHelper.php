<?php
class QRCodeHelper {
    /**
     * Tạo QR code từ nội dung text
     * @param string $content Nội dung cần mã hóa
     * @param int $size Kích thước QR code (100-1000)
     * @return string URL của QR code image
     */
    public static function generate($content, $size = 300) {
        // Sử dụng API QR code đơn giản
        $size = max(100, min(1000, $size)); // Giới hạn kích thước
        $encoded_content = urlencode($content);
        return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encoded_content}";
    }
    
    /**
     * Tạo QR code cho chuyển khoản ngân hàng
     * @param string $bank_name Tên ngân hàng
     * @param string $account_number Số tài khoản
     * @param string $account_name Tên chủ tài khoản
     * @param float $amount Số tiền
     * @param string $content Nội dung chuyển khoản
     * @return string URL của QR code
     */
    public static function generateBankTransfer($bank_name, $account_number, $account_name, $amount, $content = '') {
        // Tạo nội dung QR code theo định dạng Việt Nam
        $qr_content = "STB|{$account_number}|{$account_name}|{$amount}|{$content}";
        
        // Hoặc sử dụng định dạng đơn giản hơn
        $simple_content = "Ngân hàng: {$bank_name}\nSố TK: {$account_number}\nChủ TK: {$account_name}\nSố tiền: " . number_format($amount, 0, ',', '.') . " VNĐ\nNội dung: {$content}";
        
        return self::generate($simple_content, 400);
    }
}
?>











