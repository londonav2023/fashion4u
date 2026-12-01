<?php
/*
 Controller מחלקת
 עבור סל קניות
 הקובץ ישתמש במודל עבור סל קניות
 קובץ זה מיועד להוספה, עדכון, מחיקה, וקבלת מידע עבור סל הקניות
*/
session_start();
require_once "DB/Models/CartModel.php";


//שם המחלקה
class CartController {

	#region פעולות
	//פעולה שמוסיפה מוצר לסל קניות
	function AddToCart(string $customer_id, string $size, string $color, string $amount) {
		$product_id = $_SESSION['product_id'];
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
			$cartModel->AddToCart($cart);
		}
		catch(Exception $e){
			$message = $e->getMessage();
		}
    }
	
	//פעולה שמסירה מוצר מהסל קניות
	function DeleteFromCart(string $customer_id, string $size, string $color, string $amount){
		$product_id = $_POST['product_id'];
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
	
	//פעולה שמחפשת מוצר מסויים בסל הקניות ומחזירה אותו
	function GetExistingItemInCart(string $customer_id, string $product_id, string $size_color): CartEntity {
		$cartModel = new CartModel();
		$item = $cartModel->GetExistingItemInCart($customer_id, $product_id, $size_color);
		return $item;
	}
	
	//פעולה שמעדכנת כמות במלאי עבור מוצר מסויים
	function UpdateAmountInItem(string $customer_id, string $size, string $color, string $amount) {
		$product_id = $_SESSION['product_id'];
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
			$cartModel->UpdateAmountInItem($cart);
		}
		catch(Exception $e){
			$message = $e->getMessage();
		}	
	}
	#endregion
}
?>
