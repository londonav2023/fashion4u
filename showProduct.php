<?php
/*
קובץ ממשק המציג מידע נוסף על מוצר
*/

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();

//SQL הכנת פקודת
//מתאימה לתוך מחרוזת

$SQL = "SELECT product_id,product_name," . $_SESSION['unit_price']  . ",unit_in_stock,item_description,groups,categories,sizes,colors,image,status FROM products WHERE product_id = :id";
//$SQL = "SELECT * FROM products WHERE product_id = :id";

//שימוש בפעולה מתאימה מתוך הבקר של מוצר לקבלת מוצר לפי המק"ט שלו
//הפעולה מחזירה את המוצר לתוך משתנה אובייקט
$product = $productController->GetProductById($SQL, $_GET['product_id']);

//הגדרת מערך עם אינדקסים של צבעים של מוצר
$colorsArray= explode(' ', $product->getColors());

//הגדרת מערך עם אינדקסים של מידות של מוצר
$sizesArray= explode(' ', $product->getSizes());

//הגדרת מערך מחרוזות עבור שמות של מידות של מוצר
$productSizesNames = array();

//הגדרת מערך גלובלי שיכיל מחרוזת של מלאי של מוצר
$_SESSION['unit_in_stock'] = $product->getUnitInStock();

//שימוש בפונקציה אשר מפרקת מחרוזת למערך דו מימדי
//המערך יכיל כמויות של קומבינציות (מידה וצבע) של מוצר
$unitInStockArray = ExplodeUnitInStockString($_SESSION['unit_in_stock']);

//ספירת כמות הצבעים של המוצר - התוצאה נשמרת במשתנה
$countColorsOfSize = count($colorsArray)-1;

//הגדרת מונה
//המונה ישמש לספירת כמות הצבעים שאינה במלאי של אותה מידה של מוצר
$countColorsOfSizeNotInStock = 0;
$sizeIndexesNotInStock = "";

//לולאה שמשרשרת למחרוזת אינדקסים של מידות שאינם במלאי
//אם הכמות של צבע של מידה מסויימת שווה לאפס - ישורשר האינדקס של המידה
//במחרוזת זו, אינדקס של אותה מידה יכול להיות רשום מספר פעמים
for ($i = 0; $i < count($unitInStockArray); $i++){
	if($unitInStockArray[$i][2] == 0){
		$sizeIndexesNotInStock .= $unitInStockArray[$i][0] . " ";
	}
}

//פירוק מחרוזת אינדקסים של מידות למערך
$sizeIndexesNotInStockArray = explode(" ",$sizeIndexesNotInStock);


//הרכבת רשימה של מידות במלאי - כל מידה תוצג אם יש מלאי בלפחות צבע אחד בה
//:הלולאה עובדת באופן הבא

//יש מערך אינדקסים של כל המידות של המוצר ויש את המערך אינקדסים של מידות שהצבע שלהם לא במלאי
//בעזרת לולאה נוספת, יש לספור עבור כל מידה - כמה צבעים של אותה מידה אינם במלאי
//אם המונה מראה מספר השונה מהכמות הכוללת של צבעים של אותה מידה
//השם של המידה לא יכנס למערך מחרוזות של שמות של מידות
for ($i = 0; $i < count($sizesArray)-1; $i++) {
	
	for ($j = 0; $j < count($sizeIndexesNotInStockArray); $j++){
		if ($sizesArray[$i] == $sizeIndexesNotInStockArray[$j]){
			$countColorsOfSizeNotInStock++;
		}
	}
	
	if($countColorsOfSizeNotInStock != $countColorsOfSize){
		array_push($productSizesNames, $_SESSION['sizes'][$sizesArray[$i]]);
	}
	$countColorsOfSizeNotInStock = 0;
}

$id = $product->getProductId(); //שמירת מק"ט של המוצר

//הגדרת משתנים המכילים נתונים של המוצר
$_SESSION['product_id'] = $product->getProductId();
$name = $product->getProductName();
$price = $product->getUnitPrice();
$description = $product->getItemDescription();
$image = $product->getImage();
$imageLocation ='./Images/' . $image;

//הדפסת מידע על המוצר שנבחר
echo "<section>
        <div class='container' id='showProduct_page'>
			<div class='col-lg-6 form_border'>
				<div class='photo'>
					<img src=$imageLocation class='img-responsive' alt='a' height='70%' width='70%'/>
				</div>
			</div>
			<div class='col-lg-1'></div>
			<div class='col-lg-5 form_border'>
				<p class='boldText showProducts_productName'>$name</p>
				<p class='boldText showProducts_price'> " . number_format($price) . " ₪</p>
				<p class='showProducts_text'>$description</p>
";

//:אם המוצר נמצא במלאי - יודפסו השדות של הטופס
//מידה, צבע, וכמות
if ($product->getStatus() == 'פעיל'){
echo "
				<div class='form-group row'>
				<label for='size' class='input-sm align-right'>מידה</label>
				<div class='col-sm-4'>
					<select class='form-control input-sm' id='size'>";

echo OptionsCart($productSizesNames);

echo "</select>
				</div>
			</div>
			
				<div class='form-group row'>
					<label for='color' class='input-sm align-right'>צבע</label>
					<div class='col-sm-4' id='colorContainer'>
						
					</div>
				</div>
		
		<div class='form-group row'>
			<label for='amount' class='input-sm align-right'>כמות</label>
			<div class='col-sm-3' id='amountContainer'>
				
			</div>
		</div>";

		//אם המשתמש מחובר למערכת - הכפתור הוסף לסל יהיה פעיל
        if (isset($_SESSION['username'])){
            if ($_SESSION['username'] != 'f4u.owner@gmail.com'){
                echo "<button type='submit' class='btn btn-primary btn-md' id='add_to_cart' onClick = 'AddToCart()'>הוסף לסל</button>";
            }
        }
		//אחרת, הכפתור הוסף לסל יהיה לא פעיל ולחיצה עליו תקפיץ הודעת שגיאה
        else {
            echo "<button type='submit' class='btn btn-primary btn-md' id='not_logged_in'>הוסף לסל</button>";
        }

		//אם הדף של החנות מוצג ללא הפעלת פילטרים - הכפתור חזור לדף הקודם יוצג בטופס
        if (!$_SESSION['filterFlag']) {
            echo "&nbsp &nbsp" . AddGoBackButton();
        }
		//אחרת (דף של חנות מוצג עם פילטרים), הכפתור חזור לדף הקודם לא יוצג בטופס
		//ויוצג לאחר ביקור חדש בדף של החנות
        else{
            $_SESSION['filterFlag'] = false; //הדגל של הפילטרים חוזר להיות לא פעיל
        }
}


echo "
	</div>
</div>
</section>";

?>