<?php
// URL of the webpage containing the QR code
$url = "https://qrstuff.me/gateway/pay/81b478bc47b082daf7173754a5ca24fb";

// Fetch the HTML content from the URL
$html = file_get_contents($url);

// Check if the content was fetched successfully
if($html !== false) {
    // Load the HTML into a DOMDocument
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML($html);
    libxml_clear_errors();

    // Find the image with the class "qr_code_img"
    $img_tags = $doc->getElementsByTagName('img');
    $base64_string = '';

    foreach ($img_tags as $img) {
        $class = $img->getAttribute('class');
        if ($class == 'qr_code_img') {
            $src = $img->getAttribute('src');
            // Check if it's a base64 encoded image
            if (strpos($src, 'data:image/png;base64,') === 0) {
                $base64_string = $src;
                break;
            }
        }
    }
    
    echo $base64_string;

    // Check if the base64 string was found
    if($base64_string) {
        // Echo an HTML img tag to display the image
        echo '<img src="' . $base64_string . '" alt="QR Code">';
    } else {
        echo "QR code base64 image not found.";
    }
} else {
    echo "Failed to fetch the webpage content.";
}
?>
