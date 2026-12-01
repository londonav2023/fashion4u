<?php
/*
קובץ ממשק שמטפל בדף הצגת פרטי הזמנה
*/

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הכנסת קובץ מחלקה - בקר של הזמנה
require_once "DB/Controllers/OrderController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";

//הגדרת משתנה עבור בקר של מוצר
$prodController = new ProductController();

//SQL הכנת פקודת
//מתאימה לתוך מחרוזת

$SQL = "SELECT * FROM products WHERE product_id = :id";

//הגדרת משתנים
$orderDetails = null;
$orderArray = array();
$result = "";
$i = 0;

//שימוש בלולאה אשר מוצאת את ההזמנה לפי מספר ההזמנה
// GET הלולאה עוברת על מערך גלובלי, ומשווה בין מספר הזמנה שנשלח מ
// לבין מספר הזמנה של רשומה בתוך המערך
while ($orderDetails == null){
    if(!(strcmp( $_GET['order_id'], $_SESSION['orders_list'][$i]->getOrderId() ))){
        $orderDetails = $_SESSION['orders_list'][$i]->getOrderDetails();
    }
    $i++;
}

//פירוק מחרוזת של פרטי ההזמנה למערך
$orderArray = ExplodeOrderDetailsString($orderDetails);

$sum = 0; //הגדרת סכום הזמנה ואיפוס המשתנה
$sumVat = 0;

//הגדרת מחרוזת אשר ישורשרו בה פרטי ההזמנה
//מחרוזת זו תודפס בהמשך ללקוח
$result = "<section><br><div class='container'>
		<p class='boldText form_header'>פרטי הזמנה מס' " . $_GET['order_id'] ."</p>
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


//לולאה אשר משרשרת שורות של טבלת פרטי ההזמנה
//כל איטרציה היא שורה חדשה בטבלה
for($i = 0 ; $i < count($orderArray); $i++) {

	//שימוש בפעולה מתאימה מתוך בקר של לקוח אשר שולפת מוצר מטבלת המוצרים בבסיס הנתונים לפי המק"ט שלו
	//המוצר נשמר בתוך אובייקט
    $product = $prodController->GetProductById($SQL, $orderArray[$i][0]);
    
	//משתנים אלו מקבלים נתונים על המוצר לפי הערכים הרשומים במערך פרטי ההזמנה
	$product_name = $_SESSION['productNames'][$orderArray[$i][0]-1];
    $size = $_SESSION['sizes'][$orderArray[$i][1]];
    $color = $_SESSION['colorsNames'][$orderArray[$i][2]-1];
    $amount = $orderArray[$i][3];
    $vat = $_GET['vat'] * 0.01;
    $price = $product->getUnitPrice() * $amount; //מחיר המוצר כפול הכמות שנבחרה בסל
    $priceVat = $price + ($price * $vat);

	$sum += $price; //סכימה של מחיר המוצר
    $sumVat += $priceVat; //סכימה של מחיר המוצר

	//שרשור של שורה עם פרטי המוצר שהוזמן
    $result .= "<tr>
					<td>$product_name</td>
					<td>$size</td>
					<td>$color</td>
					<td>$amount</td>
					<td> " . number_format($price) . " ₪</td>
				  </tr> ";
} //סוף לולאה

//לאחר ששורשרו כל השורות בטבלה
//ישורשר הסכום הכולל של ההזמנה
$result .=      "</tbody>
						  </table>
						  <p class='boldText cartSumOrder'>סה''כ להזמנה: " . number_format($sum) . " ₪</p>
						  <p class='boldText cartSumOrder'>מע''מ: &nbsp % " . number_format($_GET['vat']) . "</p>
						  <p class='boldText form_header'>סה''כ לתשלום: " . number_format(ceil($sumVat)) . " ₪</p>
						  <br><br>";
//שרשור כפתור חזרה לדף הקודם
$result .= AddGoBackButton();

//HTML שרשור תגיות שסוגרות את הדף
$result .= "    </div>
			 </section>";
			 
echo $result; //הדפסת טבלת פרטי ההזמנה על המסך
?>