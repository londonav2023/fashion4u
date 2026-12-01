<?php

/*
Entity מחלקה
עבור תוצאה שמשרשרת שמות מלאים של לקוחות
*/

class CustomerFullNameEntity
{
	#region משתנים
	protected $full_name; //שם מלא
	#endregion
		
	#region תכונות
		/* 1 */
		#region שם מלא
		public function getFullName() : string
		{
			return $this->full_name;
		}
		public function setFullName($full_name)
		{
			$this->full_name = $full_name;
		}
		#endregion

		
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getFullName() . "<br>";
		}
		#endregion
	#endregion
}
 ?>