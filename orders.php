<?php
/*
קובץ ממשק שמציג טבלת הזמנות שבוצעו ע"י הלקוח
*/

//הכנסת קובץ מחלקה - בקר של הזמנה
require_once "DB/Controllers/OrderController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";

//הגדרת משתנה עבור בקר של הזמנה
$orderController = new OrderController();

//SQL הכנת פקודת
//מתאימה לתוך מחרוזת
$SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y') AS ship_date,ship_address,ship_city,status,vat FROM orders WHERE customer_id = :customer_id ORDER BY order_id DESC";

$_SESSION['orders_list'] = array(); //הגדרת מערך גלובלי

//שימוש בפעולה מתוך בקר של הזמנה אשר מחפשת בטבלת הזמנות בבסיס הנתונים את כל ההזמנות שביצע הלקוח ומחזירה אותם לתוך מערך גלובלי
$_SESSION['orders_list'] = $orderController->GetOrdersByCustomerId($SQL, $_SESSION['customer_id']);


//שימוש בפעולה מתוך בקר של הזמנה אשר מחזירה במחרוזת טבלה המציגה את כל ההזמנות שביצע הלקוח

//$result = "";
if ($_SESSION['orders_list'] != null){
    echo "<div class='container'>
            <p class='boldText form_header'>רשימת הזמנות ללקוח</p>
			  <table class='table'>
				<thead>
				  <tr>
					<th>מספר הזמנה</th>
					<th>סכום הזמנה</th>
					<th>תאריך ההזמנה</th>
					<th>תאריך המשלוח</th>
					<th>מצב הזמנה</th>
					<th></th>
				  </tr>
				</thead> 
				<tbody>";

    $i = 0;
    foreach ($_SESSION['orders_list'] as $key => $value) {

        $id = $value->getOrderId();
        $orderDetails = $value->getOrderDetails();
        $orderPrice = $value->getOrderPrice();
        $orderDate = $value->getOrderDate();
        $shipDate = $value->getShipDate();
        $status = $value->getStatus();
        $vat = $value->getVat();

        echo "<tr>
						<td>$id</td>
						<td> " . number_format($orderPrice) . " ₪</td>
						<td>$orderDate</td>
						";
        if ($shipDate != '00/00/00') {
            echo	"<td>$shipDate</td>";
        }
        else {
            echo	"<td>הזמנה לא סופקה עדיין</td>";
        }
        echo "<td>$status</td>
						<td><div class='btn-group'><a href='index.php?page=showOrder&order_id=$id&vat=$vat' class='btn btn-info btn-sm'>הצג פרטי הזמנה</a></div></td>
					  </tr> ";
        $i++;

    }

    echo          "</tbody>
							  </table>
							</div>
							";


}
else{
    echo "<p class='boldText cartSum'>לא בוצעו הזמנות!</p>";
}


//$printTable = $orderController->CreateOrdersTableForUser($_SESSION['orders_list']);

?>