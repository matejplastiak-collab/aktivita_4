require "functions.php";

$data = getData();

// bannery
foreach ($data["text_banner"] as $img => $info) {
    echo '<a href="'.$info["url"].'">';
    echo '<img src="img/'.$img.'">';
    echo '</a>';
}

// domy
foreach ($data["domy"] as $dom) {
    echo $dom["cislo_domu"];
}