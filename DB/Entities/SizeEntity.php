<?php

/*
Entity מחלקה
עבור מידות
*/
class SizeEntity
{
	#region משתנים
	protected $size_id;		//מספר מידה
	protected $size_name;	//שם מידה
	#endregion
	
	#region תכונות	
		#region מספר מידה
		public function getSizeId() : int
		{
			return $this->size_id;
		}
		public function setSizeId($id)
		{
			$this->size_id = $id;
		}
		#endregion
		
		#region שם מידה
		public function getSizeName() : string
		{
			return $this->size_name;
		}
		public function setSizeName($name)
		{
			$this->size_name = $name;
		}
		#endregion
	#endregion
	
	#region שיטות
		#region toString()
	public function toString() {
		return $this->getSizeId() . ' ' . $this->getSizeName() . "<br>";
	}
		#endregion
}
 ?>