<?php

/*
Entity מחלקה
עבור מוצרים
*/
class ProductEntity
{
	#region משתנים
	protected $product_id;			//מספר מוצר
	protected $product_name;		//שם מוצר
	protected $unit_price;			//מחיר ליחידה
	protected $unit_in_stock;		//כמות במלאי
	protected $item_description;	//תיאור המוצר
	protected $groups;				//מגדרים
	protected $categories;			//קטגוריות
	protected $sizes;				//מידות
	protected $colors;				//צבעים
	protected $image;				//תמונה
	protected $status;				//סטטוס מוצר
	#endregion
	
	#region תכונות
		/* 1 */
		#region מספר מוצר
		public function getProductId() : int
		{
			return $this->product_id;
		}
		public function setProductId($id)
		{
			$this->product_id = $id;
		}
		#endregion
		
		/* 2 */
		#region שם מוצר
		public function getProductName() : string
		{
			return $this->product_name;
		}
		public function setProductName($product_name)
		{
			$this->product_name = $product_name;
		}
		#endregion
		
		/* 3 */
		#region מחיר ליחידה
		public function getUnitPrice() : int
		{
			return $this->unit_price;
		}
		public function setUnitPrice($unit_price)
		{
			$this->unit_price = $unit_price;
		}
		#endregion
		
		/* 4 */
		#region כמות במלאי
		public function getUnitInStock() : string
		{
			return $this->unit_in_stock;
		}
		public function setUnitInStock($name)
		{
			$this->unit_in_stock = $name;
		}
		#endregion
		
		/* 5 */
		#region תיאור המוצר
		public function getItemDescription() : string
		{
			return $this->item_description;
		}
		public function setItemDescription($item_description)
		{
			$this->item_description = $item_description;
		}
		#endregion
		
		/* 6 */
		#region מגדרים
		public function getGroups() : string
		{
			return $this->groups;
		}
		public function setGroups($groups)
		{
			$this->groups = $groups;
		}
		#endregion
		
		/* 7 */
		#region קטגוריות
		public function getCategories() : string
		{
			return $this->categories;
		}
		public function setCategories($categories)
		{
			$this->categories = $categories;
		}
		#endregion
		
		/* 8 */
		#region מידות
		public function getSizes() : string
		{
			return $this->sizes;
		}
		public function setSizes($sizes)
		{
			$this->sizes = $sizes;
		}
		#endregion
		
		/* 9 */
		#region צבעים
		public function getColors() : string
		{
			return $this->colors;
		}
		public function setColors($colors)
		{
			$this->colors = $colors;
		}
		#endregion
		
		/* 10 */
		#region תמונה
		public function getImage() : string
		{
			return $this->image;
		}
		public function setImage($image)
		{
			$this->image = $image;
		}
		#endregion

		/* 14 */
		#region סטטוס מוצר
		public function getStatus() : string
		{
			return $this->status;
		}
		public function setStatus($status)
		{
			$this->status = $status;
		}
		#endregion
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getProductId() . ' ' . $this->getProductName() .  ' ' . $this->getUnitPrice() . ' '. $this->getUnitInStock() . ' ' . $this->getItemDescription() . ' ' . $this->getGroups() . ' ' . $this->getCategories() . ' ' . $this->getSizes() . ' ' . $this->getColors() . ' ' . $this->getImage()  . ' ' . $this->getStatus() . "<br>";
		}
		#endregion
	#endregion
}
 ?>