<?php
/*
 Controller מחלקת
 עבור סל קניות
 הקובץ ישתמש במודל עבור סל קניות
 קובץ זה מיועד לקבלת סל קניות והצגתו בפני המשתמש
*/
require_once "DB/Models/CartModel.php";
require_once "DB/Controllers/ProductController.php";

//שם המחלקה
class CartViewController {

	#region פעולות
	
	//פעולה שמחזירה סל קניות של משתמש מסויים לפי המספר
	//שלו
	public function GetCartByCustomerId(string $SQL, string $customer_id): array {
		$cartArray = array();
		$cartModel = new CartModel();
		$cartArray = $cartModel->GetCartByCustomerId($SQL, $customer_id);
		return $cartArray;
	}
	
	//פעולה שמוחקת את כל המוצרים מסל הקניות
	function DeleteAllCart(string $customer_id, string $product_id, string $size, string $color, string $amount){
		$str = "";
		$print = "";
		
		$size_color = $size . '_' . $color;
		
        $cart = new CartEntity();
		$cart->setCustomerId($customer_id);
		$cart->setProductId($product_id);
		$cart->setSizeColor($size_color);
		$cart->setAmount($amount);
		
		try{
			$cartModel = new CartModel();
			$cartModel->DeleteFromCart($cart);
		}
		catch(Exception $e){
			$message = $e->getMessage();
		}		
    }
	#endregion
}
?>
