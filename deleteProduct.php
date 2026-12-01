<?php
/*
קובץ ממשק המשמש למחיקת מוצר מהחנות
*/

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();

//אם המשתמש בחר כן בשביל למחוק את מוצר
if(isset($_GET["product"])) {
	
	//שימוש בפעולה מתאימה מתוך בקר של מוצר שמוחקת מוצר מהאתר
	$productController->DeleteProduct($_GET["product"]);
}

?>