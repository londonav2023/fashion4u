<?php

/*
Entity מחלקה
עבור קטגוריות
*/
class CategoryEntity
{
	#region משתנים
	protected $category_id;	 	//מספר קטגוריה
	protected $category_name; 	//שם קטגוריה
	#endregion
	
	#region תכונות
		#region מספר קטגוריה
		public function getCategoryId() : int
		{
			return $this->category_id;
		}
		public function setCategoryId($id)
		{
			$this->category_id = $id;
		}
		#endregion
		
		#region שם קטגוריה
		public function getCategoryName() : string
		{
			return $this->category_name;
		}
		public function setCategoryName($name)
		{
			$this->category_name = $name;
		}
		#endregion
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getCategoryId() . ' ' . $this->getCategoryName() . "<br>";
		}
		#endregion
	#endregion
}
?>