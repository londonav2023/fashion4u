<?php 
/*
קובץ ממשק שמבצע הזמנה חדשה
בנוסף, קובץ זה מדפיס טופס לביצוע הזמנה
*/

//הכנסת קובץ מחלקה - בקר של לקוח
require_once 'DB/Controllers/CustomerController.php';

//הכנסת קובץ מחלקה - בקר של סל הקניות
require_once "DB/Controllers/CartViewController.php";

//הכנסת קובץ מחלקה - בקר של הזמנה
require_once "DB/Controllers/OrderController.php";

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";


//הגדרת משתנה עבור בקר של סל הקניות
$cartController = new CartViewController();

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();

$orderController = new OrderController();

$customerController = new CustomerController();

//לאחר שהלקוח לוחץ על 'בצע הזמנה' - מתבצע הבלוק הבא
if(isset($_POST['place_order'])) {
	
	//הגדרת משתנים
	$customer_id = $_SESSION['customer_id'];
	$sum_order = $_SESSION['sum_order'];
	
	$date = date("Y-m-d H:i:s"); //הגדרת משתנה שיקבל תאריך ושעת הזמנה

	//הגדרת מערך עבור סל קניות
	$cart = array();
	
	//שימוש בפעולה מתוך בקר של סל הקניות אשר אוספת את כל הרשומות לפי מספר לקוח
	//הרשומות הן מתוך טבלת סל הקניות בבסיס הנתונים
	$cart = $cartController->GetCartByCustomerId("SELECT * FROM cart WHERE customer_id= :customer_id", $_SESSION['customer_id']);
	
	//הגדרת מערך עבור פר
	$orderDetailsArray = array();
	
	foreach ($cart as $key => $value) {
		$product_id = $value->getProductId();
		$size_color = explode("_", $value->getSizeColor() );
		$amount = $value->getAmount();
		
		$row = $product_id . ',' . $size_color[0] . ',' . $size_color[1] . ',' . $amount;
		array_push($orderDetailsArray, $row);
		
	}
	
	$orderDetails = implode("#", $orderDetailsArray);


	$orderController->AddOrder($customer_id, $orderDetails, $sum_order, $date, $_SESSION['vat_value']);

	while($cart != null){
		$product_id = $cart[0]->getProductId();
		$size_color = explode("_", $cart[0]->getSizeColor() );
		$amount = $cart[0]->getAmount();
		$message = $cartController->DeleteAllCart($customer_id, $product_id, $size_color[0], $size_color[1], $amount);
		$cart = $cartController->GetCartByCustomerId("SELECT * FROM cart WHERE customer_id= :customer_id", $_SESSION['customer_id']);
	}

    SendMailToUser($_SESSION['username'], $_SESSION['full_name'], $_SESSION['full_address'], $productController, $orderController);
		
}
else if ($_GET['page'] == 'order') {

$customerName = $_SESSION['username'];
$customer = $customerController->GetCustomerByEmail($_SESSION['username']);


//הגדרת משתנים שיעזרו בבניית הטופס

$first_name = $customer->getFirstName();
$last_name = $customer->getLastName();
$email = $customer->getEmail();
$address = $customer->getAddress();
$city = $customer->getCity();
$phone = $customer->getPhone();
$_SESSION['full_name'] = $first_name . ' ' . $last_name . ",<br>";
$_SESSION['full_address'] = $address . ', ' . $city . "<br>";

$printForm = "
<section>
    <div class='container'>
        <div class='col-md-8'>
            <p class='boldText form_header'>ביצוע הזמנה חדשה</p>
				<form action='index.php?page=order' method=post enctype='multipart/form-data'>
					<div class='form_border'>

						<div class='form-group row'>
							<div class='col-lg-6'>
								<label for='first_name' class='input-md'>שם פרטי</label>
								<input type='text' class='form-control input-lg' id='first_name' name='first_name' value='$first_name' required>
							</div>
							
							<div class='col-lg-6'>
								<label for='last_name' class='input-md'>שם משפחה</label>
								<input type='text' class='form-control input-lg' id='last_name' name='last_name' value='$last_name' required>
							</div>
						</div>

						<div class='form-group row'>
							<div class='col-lg-12'>
								<label for='address' class='input-md'>כתובת</label>
								<input type='text' class='form-control input-lg' id='address' name='address' value='$address' required>
							</div>
						</div>

						<div class='form-group row'>
							<div class='col-lg-6'>
								<label for='city' class='input-md'>עיר</label>
								<input type='text' class='form-control input-lg' id='city' name='city' value='$city' required>
							</div>
							
							<div class='col-lg-6'>
								<label for='phone' class='input-md'>טלפון</label>
								<input type='number' class='form-control input-lg' id='phone' name='phone' value='$phone' required>
							</div>
							
						</div>

						<br />
						<button type='submit' class='btn btn-primary btn-lg btn-block' id='place_order' name='place_order' onClick = 'PlaceOrder()'>בצע הזמנה</button>
					</div>
				</form>
        </div>
    </div>
</section>

<br><br><br>
";

$productsInCart = array();
//$cartController = new CartViewController();

//שימוש בפונקציה מתאימה מתוך הבקר לקבלת רשימה של מוצרים בסל הקניות של המשתמש
$productsInCart = $cartController->GetCartByCustomerId("SELECT * FROM cart WHERE customer_id= :customer_id", $_SESSION['customer_id']);

$printCartList = "";
$sum = 0;
$sumVat = 0;

//$prodController = new ProductController();
$printCartList .= "<section><div class='container'>
    <p class='boldText form_header'>פרטי הזמנה</p>
      <table class='table'>
        <thead>
          <tr>
            <th>שם המוצר</th>
            <th>מידה</th>
            <th>צבע</th>
            <th>כמות</th>
            <th>מחיר</th>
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
    $priceVat = $price + ($price * $_SESSION['vat_value_percent']);

    $sum += $price;
    $sumVat += ceil($priceVat); //סכימה של מחיר המוצר עם מע''מ

    $printCartList .= "<tr>
                <td>$product_name</td>
                <td>$size</td>
                <td>$color</td>
                <td>$amount</td>
                <td> " . number_format($price) . " ₪</td>
              </tr> ";
    $i++;

}

$printCartList .= "</tbody>
                      </table>
                          <p class='boldText cartSumOrder'>סה''כ להזמנה: " . number_format($sum) . " ₪</p>
						  <p class='boldText cartSumOrder'>מע''מ: &nbsp % " . number_format($_SESSION['vat_value']) . "</p>
						  <p class='boldText form_header'>סה''כ לתשלום: " . number_format($sumVat) . " ₪</p>
                      <br><br>
                    </div>";
$printCartList .= "&nbsp &nbsp". AddGoBackButton() . "</section><br><br>";


$_SESSION['sum_order'] = $sumVat;

//$printCartList = $cartController->CreateCartTableForOrder($productsInCart);

echo $printForm;
echo $printCartList;

}
?>