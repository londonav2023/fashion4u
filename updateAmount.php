<?php
/*
קובץ ממשק שמטפל בדף עדכון כמות של מוצר
קובץ זה מדפיס גם את הטופס
*/

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();

//SQL הכנת פקודת
//מתאימה לתוך מחרוזת
$SQL = "SELECT * FROM products WHERE product_id = :id";

//שימוש בפעולה מתאימה מתוך הבקר לקבלת מוצר לפי המק"ט שלו
//המוצר מוחזר לתוך האובייקט
$product = $productController->GetProductById($SQL, $_GET['product_id']);

//פירוק מחרוזת אינדקסים של צבעים של המוצר לתוך מערך
$colorsArr= explode(' ', $product->getColors());
$productColorsNames = array();

//פירוק מחרוזת אינדקסים של מידות של המוצר לתוך מערך
$sizesArr= explode(' ', $product->getSizes());
$productSizesNames = array();

//הגדרת משתנה גלובלי של מחרוזת אשר מקבל מחרוזת כמויות של קומבינציות (מידה וצבע) של מוצר
$_SESSION['unit_in_stock'] = $product->getUnitInStock();

//פירוק מחרוזת כמויות של קומבינציות של מוצר לתוך מערך
$pieces = ExplodeUnitInStockString($_SESSION['unit_in_stock']);

$lengthColor = count($colorsArr)-1; //הגדרת משתנה למספר הצבעים של המוצר

//לולאה שמרכיבה מערך עם שמות של מידות של המוצר
for ($i = 0; $i < count($sizesArr)-1; $i++) {
    array_push($productSizesNames, $_SESSION['sizes'][$sizesArr[$i]]);
}

//לולאה שמרכיבה מערך עם שמות של צבעים של המוצר
for ($i = 0; $i < count($colorsArr)-1; $i++) {
    array_push($productColorsNames, $_SESSION['colorsNames'][$colorsArr[$i]-1]);
}


$id = $product->getProductId(); //שמירת מק"ט של המוצר

//הגדרת משתנים המכילים נתונים של המוצר
$_SESSION['product_id'] = $product->getProductId();
$name = $product->getProductName(); 


//הדפסת טופס עדכון כמות של מוצר
echo "<section>
    <div class='container' id='updateAmount_page'>
		<!-- כותרת של הטופס -->
		<!-- מכילה את השם של המוצר -->
        <p class='boldText showProducts_productName'> עדכן כמות עבור המוצר: &nbsp&nbsp $name</p>
        
        <div class='col-lg-6'>
            <div class='form_border'>
                <div class='form-group row'>
					<!-- שדה מידה - בחירה מתוך רשימה -->
                    <label for='size_update' class='input-sm align-right'>מידה</label>
                    <div class='col-sm-4'>
                        <select class='form-control input-sm align-left' id='size_update'>";
						
						//שימוש בפונקציה אשר משרשרת את כל השמות של המידות הקיימות של המוצר לתוך הרשימה
                        echo OptionsCart($productSizesNames);
                        echo "</select>
                    </div>
                </div>
            
                <div class='form-group row'>
					<!-- שדה צבע - בחירה מתוך רשימה -->
                    <label for='color_update' class='input-sm align-right'>צבע &nbsp</label>
                    <div class='col-sm-4'>
                        <select class='form-control input-sm align-left' id='color_update'> ";
						
						//שימוש בפונקציה אשר משרשרת את כל השמות של הצבעים הקיימים של המוצר לתוך הרשימה
                        echo OptionsCart($productColorsNames);
                        echo "</select>
                    </div>
                </div>
                <div class='form-group row'>
					<!-- שדה כמות - מספר-->
                    <label for='amount_update' class='input-sm align-right'>כמות לעדכון</label>
                    <div class='col-sm-3' id='amountContainer_updateAmount'>
                        
                    </div>
                </div>
                
                <div class='form-group row'>
                
                    <div class='col-sm-8' id='showCurrentAmountContainer'>
                        
                    </div>
                
                </div>
                
                <button type='submit' class='btn btn-primary btn-md' id='update-button' onClick = 'UpdateAmountInCombination()'>עדכן כמות נוכחית</button>
            </div>
        </div>
    </div>
</section>";

?>