<?php
/*
Model מחלקת
עבור צבעים
בקובץ זה יש את הפעולות שמבצעות עבודה מול הבסיס נתונים

Entity -הקובץ ישתמש ב
 עבור צבע
*/

require_once "DB/Entities/ColorEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class ColorModel extends dbClass
{
	#region פעולות
	
	//פעולה שמקבלת רשימה של קודים הקסהדצימליים של צבעים
	public function getColors()
	{
		$this->connect();
		
		$colorsArray = array();
		$result = $this->connection->query("SELECT * FROM colors");
		
		while($row = $result->fetchObject('ColorEntity')) {
			array_push($colorsArray, $row->getColorHex());
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $colorsArray; //החזרת המערך
	}
	
	
	//פעולה שמקבלת רשימה של שמות של צבעים
	public function getColorsNames()
	{
		$this->connect(); //התחברות לבסיס הנתונים
		
		$colorsArray = array();
		$result = $this->connection->query("SELECT * FROM colors");
		
		while($row = $result->fetchObject('ColorEntity')) {
			array_push($colorsArray, $row->getColorName());
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $colorsArray; //החזרת המערך
	}
	#endregion
}


?>