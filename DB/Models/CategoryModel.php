<?php
/*
Model מחלקת
עבור קטגוריות
בקובץ זה יש את הפעולות שמבצעות עבודה מול הבסיס נתונים

Entity -הקובץ ישתמש ב
 עבור קטגוריה
*/

require_once "DB/Entities/CategoryEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים


//שם המחלקה
class CategoryModel extends dbClass
{
	#region פעולות
	//פעולה שמקבלת רשימה של קטגוריות
	public function getCategories()
	{
		$this->connect(); //התחברות לבסיס הנתונים
		
		$categoriesArray = array();
		$result = $this->connection->query("SELECT * FROM categories");
		
		while($row = $result->fetchObject('CategoryEntity')) {
			array_push($categoriesArray, $row->getCategoryName());
		}
		
		$this->disconnect(); //התנתקות מבסיס הנתונים
		return $categoriesArray;
	}
	#endregion
}

?>