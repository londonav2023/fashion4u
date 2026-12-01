<?php
/*
Model מחלקת
עבור מגדרים
בקובץ זה יש את הפעולות שמבצעות עבודה מול הבסיס נתונים

Entity -הקובץ ישתמש ב
 עבור מגדר
*/

require_once "DB/Entities/GroupEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class GroupModel extends dbClass
{
	#region פעולות
	//פעולה שמקבלת רשימה של מגדרים
	public function getGroups()
	{
		$this->connect(); //התחברות לבסיס הנתונים
		
		$groupsArray = array();
		$result = $this->connection->query("SELECT * FROM groups");
		
		while($row = $result->fetchObject('GroupEntity')) {
			array_push($groupsArray, $row->getGroupName());
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $groupsArray; //החזרת המערך
	}
	#endregion
}


?>