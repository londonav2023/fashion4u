<?php
/*
Model מחלקת
עבור הזמנות
בקובץ זה יש את הפונקציות שמבצעות פעולות מול הבסיס נתונים

 Entity -הקובץ ישתמש ב
 עבור הזמנה
*/
require_once "DB/Entities/OrderEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class OrderModel extends dbClass
{
											  
		#region פעולות
		
		//פעולה שמבצעת הזמנה - הוספת הזמנה חדשה
		public function AddOrder(OrderEntity $order) {
			
			$SQL = "INSERT INTO orders(customer_id, order_details, order_price, order_date, ship_address, ship_city, status, vat) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה	
			$params = array($order->getCustomerId(), $order->getOrderDetails(), $order->getOrderPrice(), $order->getOrderDate(), $order->getShipAddress(), $order->getShipCity(), $order->getStatus(), $order->getVat() );
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
		}
		

		
		//פעולה שמחזירה הזמנות של משתמש מסויים לפי המספר
		//שלו
		public function GetOrdersByCustomerId(string $param, string $customer_id): array {
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($param); //הכנת הפקודה
			$statement->execute([':customer_id'=>$customer_id]);
			$orderArray = array();
			
			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
			while($row = $statement->fetchObject('OrderEntity')) {
				$orderArray[] = $row;
			}
			
			$this->disconnect(); //התנתקות מבסיס הנתונים
			return $orderArray; //החזרת המערך
		}

		//פעולה שמחזירה רשימת הזמנות
		public function GetAllOrders(string $param): array {
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($param); //הכנת הפקודה
			$statement->execute();
			$orderArray = array();

			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
			while($row = $statement->fetchObject('OrderEntity')) {
				$orderArray[] = $row;
			}

			$this->disconnect(); //התנתקות מבסיס הנתונים
			return $orderArray; //החזרת המערך
		}

        //פעולה שמעדכנת את השדה 'תאריך משלוח' ברשומה של הזמנה
        public function UpdateStatus(string $order_id, string $status, string $shipDate) {

            $SQL = "UPDATE orders SET ship_date = ?, status = ? WHERE order_id = ?";
            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה
            $params = array($shipDate, $status, $order_id);

            $statement->execute($params); //הרצת פקודה
            $this->disconnect(); //התנתקות מבסיס הנתונים
        }


		#endregion
}
?>