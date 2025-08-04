<?php
// Set content type to image
header('Content-Type: image/png');

// Create images directory if it doesn't exist
$dir = 'images/payment';
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

// Function to create a simple image with text
function createPaymentImage($text, $filename) {
    // Create image
    $width = 200;
    $height = 200;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $bg = imagecolorallocate($image, 255, 255, 255);
    $textColor = imagecolorallocate($image, 0, 0, 0);
    
    // Fill background
    imagefill($image, 0, 0, $bg);
    
    // Add text
    $fontSize = 20;
    $fontFile = 'C:\Windows\Fonts\arial.ttf';
    
    // Get text size
    $bbox = imagettfbbox($fontSize, 0, $fontFile, $text);
    $textWidth = $bbox[2] - $bbox[0];
    $textHeight = $bbox[1] - $bbox[7];
    
    // Center text
    $x = ($width - $textWidth) / 2;
    $y = ($height + $textHeight) / 2;
    
    // Draw text
    imagettftext($image, $fontSize, 0, $x, $y, $textColor, $fontFile, $text);
    
    // Save image
    imagepng($image, $filename);
    imagedestroy($image);
}

// Create payment method images
createPaymentImage('VNPAY', 'images/payment/vnpay.png');
createPaymentImage('MOMO', 'images/payment/momo.png');
createPaymentImage('Counter Payment', 'images/payment/counter.png');

echo "Payment images generated successfully!";
?> 