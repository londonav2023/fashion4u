<?php

/*
Entity מחלקה
עבור מגדרים
*/
class GroupEntity
{
	#region משתנים
	protected $group_id; 	//מספר מגדר
	protected $group_name;	//שם מגדר
	#endregion
	
	#region תכונות
	
		#region מספר מגדר
		public function getGroupId() : int
		{
			return $this->group_id;
		}
		public function setGroupId($id)
		{
			$this->group_id = $id;
		}
		#endregion
		
		#region שם מגדר
		public function getGroupName() : string
		{
			return $this->group_name;
		}
		public function setGroupName($name)
		{
			$this->group_name = $name;
		}
		#endregion
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getGroupId() . ' ' . $this->getGroupName() . "<br>";
		}
		#endregion
	#endregion
}
 ?>