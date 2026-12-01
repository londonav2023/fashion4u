<?php
/*
קובץ ממשק שמציג טבלת הזמנות חדשות או בטיפול של לקוחות
ממשק זה קיים אך ורק למנהל האתר
*/

#region שילוב מחלקות וקבצי עזר
//הכנסת קובץ מחלקה - בקר של הזמנה
require_once "DB/Controllers/OrderController.php";

//הכנסת קובץ מחלקה - בקר של לקוח
require_once "DB/Controllers/CustomerController.php";

require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";
#endregion

#region הגדרת קונטרולרים
//הגדרת משתנה עבור בקר של הזמנה
$orderController = new OrderController();

//הגדרת משתנה עבור בקר של לקוח
$customerController = new CustomerController();


#endregion

#region עדכון סטטוס הזמנות ישנות ל-בוטלה, ושחרור מוצרים מהזמנות ישנות חזרה למלאי
//יושלם בשלב מאוחר יותר

if(isset($cancelOrderFlag)) {
    if($cancelOrderFlag){
        $product = new ProductController();

        $SQL = "SELECT * FROM orders WHERE order_date <= DATE_SUB(SYSDATE(), INTERVAL 14 DAY) AND status = 'חדשה'";
        $ordersToCancel = $orderController->GetAllOrders($SQL);

        if ($ordersToCancel){
            $keysArray = CreateKeysAssociativeArray($ordersToCancel);
            $keys_string = ConvertKeysAssociativeArrayToString($keysArray);

            $SQL = "SELECT * FROM products WHERE product_id in (" . $keys_string . ")";
            $productsToUpdate = $product->GetAllProducts($SQL, false);


            $_SESSION['unit_in_stock_array'] = array();
            CreateUnitInStockArrayForCancelledOrders($_SESSION['unit_in_stock_array'], $productsToUpdate);


            for ($i = 0 ; $i < count($ordersToCancel) ; $i++) {
                $orderDetails = $ordersToCancel[$i]->getOrderDetails();
                $orderDetailsArray = array();
                $orderDetailsArray = ExplodeOrderDetailsString($orderDetails);
                UpdateStockAfterCancellingOrder($_SESSION['unit_in_stock_array'], $orderDetailsArray);
            }

            $SQL = BuildSqlAfterCancellingOrders($_SESSION['unit_in_stock_array'], $keys_string);
            $product->UpdateUnitInStockAfterCancellingOrders($SQL);

            echo "<script type='text/javascript'>
            var keys = '$keys_string';
            alert('שים לב, ההזמנות הבאות בוטלו עקב התיישנות:\\n' + keys);
            </script>";

            $SQL = "UPDATE orders SET status='בוטלה' WHERE order_date <= DATE_SUB(SYSDATE(), INTERVAL 14 DAY) AND status = 'חדשה'";
            $product->UpdateStatusAfterCancellingOrder($SQL);
        }
    }
}

#endregion

#region שינוי סטטוס של הזמנה
if(isset($_GET['order_id'])){
    $status_message = $orderController->UpdateStatus($_GET['order_id'],$_GET['status']);
    $order_id_message = $_GET['order_id'];

    echo "<script type='text/javascript'>
    var id = '$order_id_message';
    var status = '$status_message';
	alert('סטטוס הזמנה מספר ' + id + ' עודכן ל- ' + status);
	</script>";
}
#endregion

if(isset($_POST['filterByOrderId'])) {
    $SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y &nbsp %H:%i') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y %H:%i') AS ship_date,ship_address,ship_city,status,vat FROM orders WHERE order_id=" . $_POST['orderId_ordersAdmin'] . " AND (status='חדשה' OR status='בטיפול')";
}
else if(isset($_POST['filterByStatus'])){
    if($_POST['status_ordersAdmin'] == 'הכל'){
        $SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y &nbsp %H:%i') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y %H:%i') AS ship_date,ship_address,ship_city,status,vat FROM orders WHERE status='חדשה' OR status='בטיפול' ORDER BY order_id DESC";
    }
    else{
        $SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y &nbsp %H:%i') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y %H:%i') AS ship_date,ship_address,ship_city,status,vat FROM orders WHERE status='" . $_POST['status_ordersAdmin'] . "' ORDER BY order_id DESC";
    }
}
else{
#region שליפת רשימת הזמנות פעילות
    //SQL הכנת פקודת
    //מתאימה לתוך מחרוזת
    $SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y &nbsp %H:%i') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y %H:%i') AS ship_date,ship_address,ship_city,status,vat FROM orders WHERE status='חדשה' OR status='בטיפול' ORDER BY order_id DESC";
}

$_SESSION['orders_list'] = array(); //הגדרת מערך גלובלי

//שימוש בפעולה מתוך בקר של הזמנה אשר מחפשת בטבלת הזמנות בבסיס הנתונים את כל ההזמנות של הלקוחות שהינם חדשות או בטיפול
//ומחזירה אותם לתוך מערך גלובלי
$_SESSION['orders_list'] = $orderController->GetAllOrders($SQL);

//SQL הכנת פקודת
//חדשה לתוך מחרוזת
$SQL = "SELECT CONCAT(first_name, ' ' ,last_name) AS full_name FROM customers";
$_SESSION['customers'] = array(); //הגדרת מערך גלובלי

//שימוש בפעולה מתוך בקר של לקוח אשר מחזירה לתוך מערך גלובלי רשימה של כל הלקוחות הרשומים לאתר
//כל רשומה מכילה שם מלא של לקוח
$_SESSION['customers'] = $customerController->GetAllCustomersNames($SQL);
#endregion

#region בניית טבלת הזמנות פעילות למנהל האתר
$cancelOrderFlag = false;

echo "<div class='shopNav'>
        <div class='form-group row'>
            <div class='col-lg-6'>
                <form action='index.php?page=ordersListAdmin' method=post enctype='multipart/form-data'>
                    <label for='orderId_ordersAdmin' class='input-md align-right'>מספר הזמנה:</label>
                    <div class='col-sm-3'>
                        <input type='number' class='form-control input-sm' id='orderId_ordersAdmin' name='orderId_ordersAdmin' min='1' value='1' required>   
                    </div>
                    <div class='col-sm-2'>
                        <button type='submit' class='btn btn-info btn-sm shopButton' id='filterByOrderId' name='filterByOrderId'>חפש</button>
                    </div>
                </form>
            </div>
            <div class='col-lg-6'>
                <form action='index.php?page=ordersListAdmin' method=post enctype='multipart/form-data'>
                    <label for='status_ordersAdmin' class='input-md align-right'>סטטוס הזמנה:</label>
                    <div class='col-sm-3'>
                        <select class='form-control input-sm' id='status_ordersAdmin' name='status_ordersAdmin'>
                            <option>הכל</option>
                            <option>חדשה</option>
                            <option>בטיפול</option>
                        </select>
                    </div>
                    <div class='col-sm-2'>
                         <button type='submit' class='btn btn-info btn-sm shopButton' id='filterByStatus' name='filterByStatus'>עדכן</button>
                    </div>
                </form>
            </div>
        </div>
    </div>";
if ($_SESSION['orders_list'] != null){

    echo "<div class='container'>";
    echo "<p class='boldText form_header'>רשימת הזמנות פעילות</p>
			  <table class='table'>
				<thead>
				  <tr>
					<th>מספר הזמנה</th>
					<th>שם המזמין</th>
					<th>כתובת</th>
					<th>עיר</th>
					<th>סכום הזמנה</th>
					<th>מועד ההזמנה</th>
					<th>מועד המשלוח</th>
					<th>מצב הזמנה</th>
					<th></th>
					<th></th>
				  </tr>
				</thead> 
				<tbody>";

    $i = 0;
    foreach ($_SESSION['orders_list'] as $key => $value) {

        $id = $value->getOrderId();
        $customerId = $value->getCustomerId()-1;
        $fullName = $_SESSION['customers'][$customerId];
        $address = $value->getShipAddress();
        $city = $value->getShipCity();
        $orderPrice = $value->getOrderPrice();
        $orderDate = $value->getOrderDate();
        $shipDate = $value->getShipDate();
        $status = $value->getStatus();
        $vat = $value->getVat();


        echo "<tr>
						<td>$id</td>
						<td>$fullName</td>
						<td>$address</td>
						<td>$city</td>
						<td>" . number_format($orderPrice) . " ₪</td>
						<td>$orderDate</td>
						";
        echo "<td>הזמנה לא סופקה עדיין</td>";
        echo "<td>$status</td>
						<td><div class='btn-group'><a href='index.php?page=ordersListAdmin&order_id=$id&status=$status' class='btn btn-info btn-sm'>עדכן סטטוס הזמנה</a></div></td>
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
    echo "<p class='boldText cartSum'>אין הזמנות חדשות</p>";
}
#endregion

//$printTable = $orderController->CreateOrdersTableForAdmin($_SESSION['orders_list'], $_SESSION['customers']);

?>