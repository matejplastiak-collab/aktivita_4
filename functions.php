function getData() {
    $json = file_get_contents("data.json");
    return json_decode($json, true);
}