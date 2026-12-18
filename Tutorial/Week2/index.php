<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        Your remaining PHP code will go here.

        $categories = ["Laptop","Phones", "Accessories", "Audio"];
        echo implode(",", $categories);
        foreach ($categories as $category){
            echo $category ."<br>";
        }
        $product=[
            "name"=>."Wireless Mouse",
            "price"=>"850",
            "stock"=>"12"
        ];
        echo $product ["name"]
        foreach ($product as $productkey => $productvalue) {
            echo ;
            
        }
           $products = [
               ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
               ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
    // Add at least three more products
    ];
    print_r($products[0])
    echo $products[1]["name"];
    foreach ($products as $value){
        echo "name: {$value["name"]}<br>";
     
    ?>
</body>
</html>
