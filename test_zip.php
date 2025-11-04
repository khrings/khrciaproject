<?php
if (extension_loaded('zip')) {
    echo "Zip extension is loaded.\n";
    if (class_exists('ZipArchive')) {
        echo "ZipArchive class is available.\n";
        $zip = new ZipArchive();
        echo "ZipArchive object created successfully.\n";
    } else {
        echo "ZipArchive class is not available.\n";
    }
} else {
    echo "Zip extension is not loaded.\n";
}
?>
