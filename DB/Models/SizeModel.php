<?php
/*
Model מחלקת
עבור מידות
בקובץ זה יש את הפונקציות שמבצעות פעולות מול הבסיס נתונים

 Entity -הקובץ ישתמש ב
 עבור מידה
*/
require_once "DB/Entities/SizeEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class SizeModel extends dbClass
{
	#region פעולות
	//פעולה שמקבלת רשימה של מגדרים
	public function getSizes()
	{
		$this->connect(); //התחברות לבסיס הנתונים
		
		$sizesArray = array();
		$result = $this->connection->query("SELECT * FROM sizes");
		
		while($row = $result->fetchObject('SizeEntity')) {
			array_push($sizesArray, $row->getSizeName());
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $sizesArray; //החזרת המערך
	}
	#endregion
}


?>