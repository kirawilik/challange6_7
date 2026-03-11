<?php

$products = [
 "laptop" => ["Dell","Accent ","HP"],
 "phone" => ["Samsung","Iphone","Xiaomi"],
 "tablet" => ["Ipad","Samsung Tab"],
 "book" => ["Math","Science"],
 "chair" => ["Office chair","Wood chair"]
];

$sortOrder = $_GET['sort'] ?? null;

?>

<h1>-------- Product Catalog --------</h1>

<form method="get" style="margin-bottom:20px;">
    <label>Tri des marques :</label>
    <select name="sort" onchange="this.form.submit()">
        <option value="">--Choisir--</option>
        <option value="asc" <?php if($sortOrder=='asc') echo 'selected'; ?>>A → Z</option>
        <option value="desc" <?php if($sortOrder=='desc') echo 'selected'; ?>>Z → A</option>
    </select>
</form>

<ol>
<?php
foreach($products as $product => $brands){
    
    echo "<li>";
    echo "<a href='?category=$product" . ($sortOrder ? "&sort=$sortOrder" : "") . "'>$product</a>";

    if(isset($_GET["category"]) && $_GET["category"] == $product){
        $displayBrands = $brands;

        if($sortOrder == 'asc'){
            sort($displayBrands);
        } elseif($sortOrder == 'desc'){
            rsort($displayBrands);
        }

        echo "<ul>";
        foreach($displayBrands as $brand){
            echo "<li>$brand</li>";
        }
        echo "</ul>";
    }

    echo "</li>";
}
?>
</ol>