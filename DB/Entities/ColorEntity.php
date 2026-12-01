<?php

/*
Entity מחלקה
עבור צבעים
*/
class ColorEntity
{
	#region משתנים
	protected $color_id; 	//מספר צבע
	protected $color_name; 	//שם צבע
	protected $color_hex; 	//קוד הקסהדצימלי של צבע
	#endregion
	
	#region תכונות
		#region מספר צבע
		public function getColorId() : int
		{
			return $this->color_id;
		}
		public function setColorId($id)
		{
			$this->color_id = $id;
		}
		#endregion
	
		#region שם צבע
		public function getColorName() : string
		{
			return $this->color_name;
		}
		public function setColorName($name)
		{
			$this->color_name = $name;
		}
		#endregion
	
		#region קוד הקסהדצימלי של צבע
		public function getColorHex() : string
		{
			return $this->color_hex;
		}
		public function setColorHex($hex)
		{
			$this->color_hex = $hex;
		}
		#endregion
		
	#endregion
	
	#region שיטות
	public function toString() {
		return $this->getColorId() . ' ' . $this->getColorName() . ' ' . $this->getColorHex() . "<br>";
	}
	#endregion
}
 ?>