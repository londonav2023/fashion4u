<?php
/*
קובץ ממשק שמטפל בדף סל קניות
*/

//הכנסת קובץ מחלקה - בקר של סל קניות
require_once "DB/Controllers/CartViewController.php";

//הגדרת מערך לרשימה של מוצרים בסל הקניות
$productsInCart = array();

//הגדרת משתנה עבור בקר של סל הקניות
$cartController = new CartViewController();
$productController = new ProductController();

//שימוש בפעולה מתאימה מתוך הבקר שמקבלת רשימה של מוצרים בסל הקניות של המשתמש
//ומחזירה אותה לתוך מערך
$productsInCart = $cartController->GetCartByCustomerId("SELECT * FROM cart WHERE customer_id= :customer_id", $_SESSION['customer_id']);

//שימוש בפעולה מתאימה מתוך הבקר ליצירת טבלת מוצרים בסל הקניות

$printCartList = "";

//$printCart = $cartController->CreateCartTable($productsInCart);
if ($productsInCart != null){
    $sum = 0;
    $printCartList .= "
			<div class='container'>
			  <p class='boldText cartSum'>סל קניות</p>
				  <table class='table'>
					<thead>
					  <tr>
						<th>שם המוצר</th>
						<th>מידה</th>
						<th>צבע</th>
						<th>כמות</th>
						<th>מחיר</th>
						<th></th>
					  </tr>
					</thead> 
					<tbody>";

    $i = 0;
    foreach ($productsInCart as $key => $value) {
        $customer_id = $_SESSION['customer_id'];
        $product_id = $value->getProductId();
        $size_color = $value->getSizeColor();
        $pieces = explode('_', $size_color);
        $amount = $value->getAmount();
        $size = $_SESSION['sizes'][$pieces[0]];
        $color = $_SESSION['colorsNames'][$pieces[1]-1];
        $product = $productController->GetProductById("SELECT * FROM products WHERE product_id = :id", $product_id);
        $product_name = $product->getProductName();
        $price = $product->getUnitPrice() * $amount;

        $sum += $price;

        $printCartList .= "<tr>
						<td><a href='index.php?page=showProduct&product_id=$product_id' class='hidden-sm'>$product_name</a></td>
						<td>$size</td>
						<td>$color</td>
						<td>$amount</td>
						<td>" . number_format($price) . " ₪</td>
						<td><button type='submit' class='btn btn-info btn-md' id='delete_from_cart' onClick = 'DeleteFromCart($customer_id, $product_id, $pieces[0], $pieces[1], $amount)'>הסר מסל הקניות</button></td>
					  </tr> ";
        $i++;

    }

    $printCartList .= "</tbody>
							  </table>
							  <p class='boldText cartSum'>סה''כ להזמנה: " . $sum . " ₪</p>
							  <br><br><a class='btn btn-primary btn-md' href='index.php?page=order'>בצע הזמנה</a>
							</div>
							";
}
else{
    $printCartList .= "<p class='boldText cartSum'>אין מוצרים בסל הקניות</p>";
}


//הדפסת הטבלה באתר
echo $printCartList;
?>