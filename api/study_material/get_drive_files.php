<?php

header("Content-Type: application/json");

$folder_id = $_GET['folder_id'];

$api_key = "AIzaSyDs2o3pMbWPzDRIKZ94f77aPYoeGHKMNMo";

$url = "https://www.googleapis.com/drive/v3/files?q='".$folder_id."'+in+parents&key=".$api_key;

$response = file_get_contents($url);

echo $response;