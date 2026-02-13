$api_url = "http://127.0.0.1:5000/api/recommend?product_id=1&n=4";
$resp = @file_get_contents($api_url);
var_dump($resp); // debug

if ($resp === FALSE) {
    echo "<div>ไม่สามารถโหลดคำแนะนำได้</div>";
} else {
    $data = json_decode($resp, true);
    var_dump($data); // debug

    $items = $data['recommendations'] ?? [];

    if (empty($items)) {
        echo "<div>ไม่มีคำแนะนำ</div>";
    } else {
        echo '<div class="product-grid">';
        foreach ($items as $it) {
            $pid = htmlspecialchars($it['id']);
            $name = htmlspecialchars($it['name']);
            $cat = htmlspecialchars($it['category']);
            $price = number_format($it['price']);
            $img = htmlspecialchars($it['image_url'] ?? 'img/default.jpg');

            echo "
            <a href='product_details.php?product_id={$pid}' class='product-link'>
              <div class='product-item'>
                <img src='{$img}' alt='{$name}' style='max-width:200px;'>
                <p><strong>{$cat}</strong> {$name}</p>
                <p class='price'>{$price} บาท</p>
              </div>
            </a>
            ";
        }
        echo '</div>';
    }
}
