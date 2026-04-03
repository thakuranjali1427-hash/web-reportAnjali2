<?php
// File path
$filename = "example.txt";

// --- WRITE OPERATION ---
// यो code ले file create गर्छ र नयाँ content लेख्छ (existing content overwrite हुन्छ)
$file_content = "Hello, this is the first line.\n";
if (file_put_contents($filename, $file_content)) {
    echo "File written successfully.<br>";
} else {
    echo "Error writing file.<br>";
}

// --- APPEND OPERATION ---
// यो code ले file मा नयाँ content append गर्छ
$append_content = "This line is appended.\n";
if (file_put_contents($filename, $append_content, FILE_APPEND)) {
    echo "Content appended successfully.<br>";
} else {
    echo "Error appending content.<br>";
}

// --- READ OPERATION ---
// यो code ले file को content read गर्छ र display गर्छ
if (file_exists($filename)) {
    $read_content = file_get_contents($filename);
    echo "<h3>File Content:</h3>";
    echo "<pre>$read_content</pre>";
} else {
    echo "File does not exist.";
}
?>