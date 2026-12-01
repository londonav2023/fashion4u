<?php
/*
Model מחלקת
עבור סל הקניות
בקובץ זה יש את הפעולות שמבצעות עבודה מול הבסיס נתונים

 Entity -הקובץ ישתמש ב
 עבור סל קניות
*/
require_once "DB/Entities/CartEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class CartModel extends dbClass
{
	#region פעולות
	
	//פעולה שמוסיפה מוצר לסל קניות
	public function AddToCart(CartEntity $cart) {
		
		// SQL הגדרת מחרוזת עבור פקודת
		$SQL = "INSERT INTO cart(customer_id, product_id, size_color, amount) VALUES(?, ?, ?, ?)";
		$this->connect(); //התחברות לבסיס הנתונים
		$statement = $this->connection->prepare($SQL);	
		$params = array($cart->getCustomerId(), $cart->getProductId(), $cart->getSizeColor(), $cart->getAmount() );
		
		$statement->execute($params);
		$this->disconnect(); //התנתקות מבסיס הנתונים
	}
	
	
	//פעולה שמעדכנת כמות במוצר בסל קניות
	public function UpdateAmountInItem(CartEntity $cart) {
		
		// SQL הגדרת מחרוזת עבור פקודת
		$SQL = "UPDATE cart SET amount = ? WHERE customer_id = ? AND product_id = ? AND size_color = ?";
		$this->connect(); //התחברות לבסיס הנתונים
		$statement = $this->connection->prepare($SQL);	
		$params = array($cart->getAmount(), $cart->getCustomerId(), $cart->getProductId(), $cart->getSizeColor() );
		
		$statement->execute($params);
		$this->disconnect(); //התנתקות מבסיס הנתונים
	}
	
	
	//פעולה שמסירה מוצר מהסל קניות
	public function DeleteFromCart(CartEntity $cart) {
		
		// SQL הגדרת מחרוזת עבור פקודת
		$SQL = "DELETE FROM cart WHERE customer_id = ? AND product_id = ? AND size_color = ? AND amount = ?";
		$this->connect(); //התחברות לבסיס הנתונים
		$statement = $this->connection->prepare($SQL);	
		$params = array($cart->getCustomerId(), $cart->getProductId(), $cart->getSizeColor(), $cart->getAmount() );
		
		$statement->execute($params);
		$this->disconnect(); //התנתקות מבסיס הנתונים
	}
	
	
	//פעולה שמחזירה סל קניות של משתמש מסויים לפי המספר המזהה
	//שלו
	public function GetCartByCustomerId(string $param, string $customer_id): array {
		$this->connect(); //התחברות לבסיס הנתונים
		$statement = $this->connection->prepare($param); //הכנת הפקודה
		$statement->execute([':customer_id'=>$customer_id]);
		$cartArray = array();
		
		//לולאה שרצה על התוצאה של פקודת
		//SQL
		//ומחזירה כל תוצאה לתוך מערך
		while($row = $statement->fetchObject('CartEntity')) {
			$cartArray[] = $row;
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $cartArray; //החזרת המערך
	}
	
	
	//פעולה שמחפשת מוצר מסויים בסל הקניות ומחזירה אותו
	public function GetExistingItemInCart(string $customer_id, string $product_id, string $size_color): CartEntity {
		//SQL שימוש בפקודת
		//בשביל לבדוק אם המוצר קיים בסל הקניות של המשתמש
		$SQL = "SELECT * FROM cart WHERE customer_id = ? AND product_id = ? AND size_color = ?";
		$this->connect(); //התחברות לבסיס הנתונים
		$statement = $this->connection->prepare($SQL); //הכנת הפקודה	
		$params = array($customer_id, $product_id, $size_color);
		
		$statement->execute($params);
		$item = $statement->fetchObject('CartEntity');
		$this->disconnect(); //התנתקות מבסיס הנתונים
		
		//אם המוצר נמצא - החזרת אובייקט של המוצר שנמצא
		if ($item != null) {
			return $item;
		}
		
		//אחרת (מוצר לא נמצא) - החזרת אובייקט ריק
		else {
			$notfound = new CartEntity();
			$notfound->setCustomerId("not found");
			$notfound->setProductId("not found");
			$notfound->setSizeColor("not found");
			$notfound->setAmount("not found");
			
			return $notfound;
		}
	}
	#endregion
}
?>