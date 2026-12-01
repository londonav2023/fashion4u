<?php
/*
 באתר POST קובץ ממשק שמבצע פעולות של
*/

#region שילוב מחלקות וקבצי עזר
//הכנסת קובץ מחלקה - בקר של סל קניות
require_once "DB/Controllers/CartController.php";

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";
#endregion

#region הוספה/הסרה מסל הקניות
//התנאי מתקיים אם מתבצעת
//אחת מהפעולות של סל הקניות
if(isset($_POST['action'])) 
{
	$customer_id = $_SESSION['customer_id'];
	
	//שימוש בפונקציה אשר ממירה שם של תכונה לאינדקס
	$size = ChangeAttributeToIndex($_POST['size'], $_SESSION['sizes'], 0); //משתנה מקבל אינדקס של מידה שנבחרה
	$color = ChangeAttributeToIndex($_POST['color'], $_SESSION['colorsNames'], 1); //משתנה מקבל אינדקס של צבע שנבחר

	$amount = $_POST['amount']; //קבלת נתון של כמות מתוך שדה
	
	switch($_POST['action']):
		
	/* דף הצג מוצר - הוסף לסל */
	//הוספה לסל
	case 'add':	
				//הגדרת משתנים עבור בקרים
				$cartController = new CartController();
				$productController = new ProductController();
				
				$newAmount = ChangeUnitInStockAmounts(-$amount, $size, $color, $_SESSION['unit_in_stock']); //קבלת מחרוזת חדשה המכילה עדכון של הכמות של הקומבינציה של המוצר
				
				//אם הסטטוס שחזר מהפונקציה הוא
				// OUT_OF_STOCK
				// תוצג הודעת שגיאה על המסך
				if ($newAmount == "OUT_OF_STOCK"){
					$message = "המוצר חסר בצבע ובמידה שנבחרו, שנה צבע ומידה";
				}
				//אחרת תתבצע הוספת מוצר לסל - קומבינציה המכילה מידה, צבע, וכמות
				else {
					$product_id = $_SESSION['product_id'];
					$size_color = $size . '_' . $color;
					
					//שימוש בפעולה מתוך בקר של סל קניות אשר מחפשת מוצר מסויים בסל הקניות ומחזירה אותו
					$item = $cartController->GetExistingItemInCart($customer_id, $product_id, $size_color);
					
					//אם הכמות של הקומבינציה של המוצר שווה לאפס - החזרת הודעת שגיאה
					if($item->getProductId() == "not found"){
						$cartController->AddToCart($customer_id, $size, $color, $amount);
					}
					//אחרת, עדכון הכמות של המוצר הקיים בסל הקניות
					else{
					    $amountForUpdate = $item->getAmount() + $amount;
						$cartController->UpdateAmountInItem($customer_id, $size, $color, $amountForUpdate);
					}
					
					try{
						//עדכון הכמות של הקומבינציה של אותו המוצר
						$_SESSION['unit_in_stock'] = $newAmount;
						
						//שימוש בפעולה מתוך בקר של מוצר אשר מעדכנת מחרוזת של כמויות של קומבינציות של מוצר
						$productController->UpdateUnitInStock($newAmount, $product_id);
						$message = "המוצר נוסף בהצלחה לסל הקניות!";
                        
						//במידה והכמויות של כל הקומבינציות של המוצר שוות לאפס - יתבצע עדכון של הסטטוס של המוצר ל-לא פעיל
						$productController->UpdateStatus($product_id);
					}
					catch(Exception $e){
						$message = $e->getMessage();
					}
				}		
				break;

	/* דף הצג סל קניות - הסר מסל הקניות */
	//הסרה מהסל
	case 'remove':
				//הגדרת משתנים עבור בקרים
				$cartController = new CartController();
				$productController = new ProductController();
				
				$SQL = "SELECT * FROM products WHERE product_id = :id"; // מתאימה SQL הגדרת מחרוזת המכילה פקודת
				
				$product_id = $_POST['product_id'];
				$product = $productController->GetProductById($SQL, $product_id); //שימוש בפעולה אשר מחזירה מוצר לפי מק"ט שלו
				$_SESSION['unit_in_stock'] = $product->getUnitInStock();
				
				$newAmount = ChangeUnitInStockAmounts($amount, $size, $color, $_SESSION['unit_in_stock']); //קבלת מחרוזת חדשה המכילה עדכון של הכמות של הקומבינציה של המוצר
				
				$message = $cartController->DeleteFromCart($customer_id, $size, $color, $amount);	//שימוש בפעולה מתוך בקר של סל קניות אשר מוחקת מוצר מסל הקניות	
				
				try{
					//עדכון הכמות של הקומבינציה של אותו המוצר
					$_SESSION['unit_in_stock'] = $newAmount;
					
					//שימוש בפעולה מתוך בקר של מוצר אשר מעדכנת מחרוזת של כמויות של קומבינציות של מוצר
					$productController->UpdateUnitInStock($newAmount, $product_id);
					$message = "המוצר נמחק מסל הקניות!";
					
					//במידה והכמות של הקומבינציה של המוצר שונה מאפס והמוצר כרגע לא במלאי - יתבצע עדכון של הסטטוס של המוצר ל- פעיל
                    $productController->UpdateStatus($product_id);
				}
				catch(Exception $e){
					$message = $e->getMessage();
				}
				break;
	endswitch;
	die($message); //יציאה מהקובץ - הדפסת הודעה מתאימה למשתמש
}

#endregion

#region דף הצג מוצר - בחירת צבע חדש
//התנאי מתקיים אם המשתמש בחר צבע חדש מתוך הטופס בדף הצג מוצר
if(isset($_POST['amountField']))
{
	//שימוש בפונקציה אשר ממירה שם של תכונה לאינדקס
	$size = ChangeAttributeToIndex($_POST['size'], $_SESSION['sizes'], 0); //משתנה מקבל אינדקס של מידה שנבחרה
	$color = ChangeAttributeToIndex($_POST['color'], $_SESSION['colorsNames'], 1); //משתנה מקבל אינדקס של צבע שנבחר
	
	$unitInStockArray = ExplodeUnitInStockString($_SESSION['unit_in_stock']); //פירוק מחרוזת של כמויות של קומבינציות של מוצר למערך דו מימדי
	
	//לולאה שמחפשת את המידה והצבע שנבחרו בטופס, לאחר שנמצאו נשמרת הכמות של הקומבינציה
	for ($i = 0; $i < count($unitInStockArray); $i++) {
		if ($size == $unitInStockArray[$i][0] && $color == $unitInStockArray[$i][1]) {
            $maximumAmountToReturn = strval($unitInStockArray[$i][2]);
            die($maximumAmountToReturn);	//יציאה מהקובץ - החזרת הכמות של הקומבינציה
		}
	}

}
#endregion

#region דף הצג מוצר - בחירת מידה חדשה
//התנאי מתקיים אם המשתמש בחר מידה חדשה מתוך הטופס בדף הצג מוצר
if(isset($_POST['colorField'])) 
{
	$size = ChangeAttributeToIndex($_POST['size'], $_SESSION['sizes'], 0); //משתנה מקבל אינדקס של מידה שנבחרה
	$unitInStockArray = ExplodeUnitInStockString($_SESSION['unit_in_stock']); //פירוק מחרוזת של כמויות של קומבינציות של מוצר למערך דו מימדי
	$colorsInStockIndexes = "";

	//שרשור אינדקסים של צבעים שהם במלאי לתוך מחרוזת
	for ($i = 0; $i < count($unitInStockArray); $i++){
		if ($size == $unitInStockArray[$i][0]) {
			if($unitInStockArray[$i][2] != 0){
				$colorsInStockIndexes .= $unitInStockArray[$i][1] . " ";
			}
		}
	}
	
	//פירוק מחרוזת אינדקסים של צבעים למערך
	$colorsInStockArray = explode(" ",$colorsInStockIndexes);
	
	$colorsInStockNames = array();
	
	//לולאה שמרכיבה מערך עם שמות של צבעים קיימים עבור המוצר
	for ($i = 0; $i < count($colorsInStockArray)-1; $i++) {
		array_push($colorsInStockNames, $_SESSION['colorsNames'][$colorsInStockArray[$i]-1]);
	}

	$colorsInStockToReturn = implode(" ",$colorsInStockNames); //הרכבת מחרוזת עם שמות של צבעים ממערך שהורכב מלולאה
	die($colorsInStockToReturn); //יציאה מהקובץ - החזרת מחרוזת עם שמות של צבעים קיימים
	
}
#endregion

#region דף עדכן כמות - בחירת מידה/צבע חדש/ה
if(isset($_POST['amountField_updateAmount']))
{
    //שימוש בפונקציה אשר ממירה שם של תכונה לאינדקס
    $size = ChangeAttributeToIndex($_POST['size'], $_SESSION['sizes'], 0); //משתנה מקבל אינדקס של מידה שנבחרה
    $color = ChangeAttributeToIndex($_POST['color'], $_SESSION['colorsNames'], 1); //משתנה מקבל אינדקס של צבע שנבחר

    $unitInStockArray = ExplodeUnitInStockString($_SESSION['unit_in_stock']); //פירוק מחרוזת של כמויות של קומבינציות של מוצר למערך דו מימדי

    //לולאה שמחפשת את המידה והצבע שנבחרו בטופס, לאחר שנמצאו נשמרת הכמות של הקומבינציה
    for ($i = 0; $i < count($unitInStockArray); $i++) {
        if ($size == $unitInStockArray[$i][0] && $color == $unitInStockArray[$i][1]) {
            $minimumAmountToReturn = strval(-$unitInStockArray[$i][2]);
            die($minimumAmountToReturn);	//יציאה מהקובץ - החזרת הכמות של הקומבינציה
        }
    }
}
#endregion

#region דף עדכן כמות - לחיצה על עדכון כמות
//התנאי מתקיים אם מנהל האתר בחר במידה וצבע, רשם כמות לעדכון, ולחץ על עדכון כמות
if(isset($_POST['newAmount']))
{
    $productController = new ProductController(); //הגדרת משתנה עבור בקר
	
	//שימוש בפונקציה אשר ממירה שם של תכונה לאינדקס
    $size = ChangeAttributeToIndex($_POST['size'], $_SESSION['sizes'], 0); //משתנה מקבל אינדקס של מידה שנבחרה
    $color = ChangeAttributeToIndex($_POST['color'], $_SESSION['colorsNames'], 1); //משתנה מקבל אינדקס של צבע שנבחר
    $amount = $_POST['amount']; //קבלת נתון של כמות מתוך שדה

    if($amount == null){
        $message = 'אנא מלא כמות להוספה';
    }
    else{
        $unitInStockNew = ChangeUnitInStockAmounts($amount, $size, $color, $_SESSION['unit_in_stock']);

        //שימוש בפעולה מתוך בקר של מוצר שמעדכנת כמויות של קומבינציות של מוצר
        $productController->UpdateUnitInStock($unitInStockNew, $_SESSION['product_id']);

        //שימוש בפעולה מתוך בקר של מוצר שמעדכנת סטטוס של מוצר - במידה וכל הכמויות של הקומבינציות שוות לאפס
        $productController->UpdateStatus($_SESSION['product_id']);
        $_SESSION['unit_in_stock'] = $unitInStockNew;
        $message = 'הכמות עודכנה עבור מידה וצבע';
    }
	//שימוש בפונקציה אשר מעדכנת כמות של קומבינציה מסויימת של מוצר ומחזירה מחרוזת חדשה
    die($message); //יציאה מהקובץ - החזרת הודעה למשתמש שהפעולה בוצעה בהצלחה
}
#endregion

?>