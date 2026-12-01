<?php

/*
Entity מחלקה
עבור סל קניות
*/
class CartEntity
{
	#region משתנים
	protected $customer_id; //מספר לקוח
	protected $product_id; 	//מספר מוצר
	protected $size_color; 	//מידה וצבע
	protected $amount; //כמות
	#endregion
		
	#region תכונות		
		/* 1 */
		#region מספר לקוח
		public function getCustomerId() : string
		{
			return $this->customer_id;
		}
		public function setCustomerId($customer_id)
		{
			$this->customer_id = $customer_id;
		}
		#endregion
		
		/* 2 */
		#region מספר מוצר
		public function getProductId() : string
		{
			return $this->product_id;
		}
		public function setProductId($product_id)
		{
			$this->product_id = $product_id;
		}
		#endregion
		
		/* 3 */
		#region מידה וצבע
		public function getSizeColor() : string
		{
			return $this->size_color;
		}
		public function setSizeColor($size_color)
		{
			$this->size_color = $size_color;
		}
		#endregion
		
		/* 4 */
		#region כמות
		public function getAmount() : string
		{
			return $this->amount;
		}
		public function setAmount($amount)
		{
			$this->amount = $amount;
		}
		#endregion
		
		
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getCustomerId() . ' ' . $this->getProductId() . ' ' . $this->getSizeColor() . ' ' . $this->getAmount() . ' ' . "<br>";
		}
		#endregion
	#endregion
}
 ?>