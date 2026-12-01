<?php

/*
Entity מחלקה
עבור תוצאת ספירת מוצרים בטבלת מוצרים
*/
class ProductCountEntity
{
	#region משתנים
	protected $count;			//מספר מוצר
	#endregion
	
	#region תכונות
		#region מספר מוצר
		public function getCount() : string
		{
			return $this->count;
		}
		public function setCount($count)
		{
			$this->count = $count;
		}
		#endregion
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getCount() . "<br>";
		}
		#endregion
	#endregion
}
 ?>