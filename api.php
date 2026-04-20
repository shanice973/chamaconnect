<?php
header('Content-Type: application/json');
// Just output the JSON file content
echo file_get_contents("data.json");
?>