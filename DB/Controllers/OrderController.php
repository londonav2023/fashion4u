<?php
/*
 Controller מחלקת
 עבור הזמנות
 הקובץ ישתמש במודל עבור הזמנות
 קובץ זה מיועד להוספה, עדכון, מחיקה, וקבלת מידע עבור הזמנות
*/
require_once "DB/Models/OrderModel.php";


//שם המחלקה
class OrderController {

	#region פעולות
	
	//פעולה שמוסיפה הזמנה לטבלה בבסיס הנתונים
	public function AddOrder($customer_id, $orderDetails, $sum, $date, $vat) {

		$shipAddress = $_POST["address"];
		$shipCity = $_POST["city"];
		
        $order = new OrderEntity();
		$order->setCustomerId($customer_id);
		$order->setOrderDetails($orderDetails);
		$order->setOrderPrice($sum);
		$order->setOrderDate($date);
		$order->setShipAddress($shipAddress);
		$order->setShipCity($shipCity);
		$order->setStatus('חדשה');
        $order->setVat($vat);
		
		$orderModel = new OrderModel();
		
		$orderModel->AddOrder($order);
    }

	//פעולה שמחזירה רשימת הזמנות לפי מספר לקוח
    public function GetOrdersByCustomerId(string $SQL, string $customer_id): array {
        $ordersArray = array();
        $orderModel = new OrderModel();
        $ordersArray = $orderModel->GetOrdersByCustomerId($SQL, $customer_id);
        return $ordersArray;
    }

	//פעולה שמחזירה רשימת הזמנות
    public function GetAllOrders(string $SQL): array {
        $ordersArray = array();
        $orderModel = new OrderModel();
        $ordersArray = $orderModel->GetAllOrders($SQL);
        return $ordersArray;
    }

    //פעולה שמעדכנת סטטוס הזמנה
    public function UpdateStatus(string $order_id, string $status) : string {

	    $newStatus = "";
	    $shipDate = "";
	    if($status == 'חדשה'){
            $newStatus = 'בטיפול';
        }
        else if($status == 'בטיפול'){
            $newStatus = 'סופקה';
            $shipDate = date("Y-m-d H:i:s");
        }

        $orderModel = new OrderModel();
        $orderModel->UpdateStatus($order_id, $newStatus, $shipDate);
        return $newStatus;
    }

	#endregion
}
?>
