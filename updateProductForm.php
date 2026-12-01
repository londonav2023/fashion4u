<?php
/*
קובץ ממשק שמטפל בדף עדכון מוצר
קובץ זה מדפיס גם את הטופס
*/

#region שילוב מחלקות וקבצי עזר
//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include 'functions.php';
#endregion

#region הגדרת משתני עזר
//הגדרת משתנה אינדקס שבעזרתו ניתן לחפש אינדקס של תכונה שרשומה במחרוזת
$_SESSION['index'] = 0;

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();
#endregion

#region ביצוע פעולת עדכון מוצר
//בלחיצה על 'עדכן מוצר' - מתעדכן המוצר בטבלת מוצרים
if(isset($_POST['update_product'])) {

	//הגדרת מחרוזת עבור שם של קובץ תמונה
	$img = "";

	//אתחול מחרוזות
	//המחרוזות הינם הנתונים של המוצר אשר סומנו ב-וי ע"י המנהל
	//כל מחרוזת מכילה אינדקסים המייצגים את אותה תכונה - מגדרים, מידות, צבעים, של המוצר
	$_SESSION['group'] = "";
	$_SESSION['size'] = "";
	$_SESSION['color'] = "";
	
	$unit_in_stock = 0;
	$curr_string = "";
	$str_units = array();
	
	$keys = array_keys($_POST);
	
	for($i = 0; $i< count($keys); $i++) {  
		
			//שרשור אינדקסים של מגדרים
			if (strpos($keys[$i], 'group') !== false) {
			
				$_SESSION['group'] .= $keys[$i] . " ";
				$_SESSION['group'] = str_replace('group', '', $_SESSION['group']);
			}	
			
			
			//שרשור אינדקסים של מידות
			if (strpos($keys[$i], 'size') !== false) {
				$_SESSION['size'] .= $keys[$i] . " ";
				$_SESSION['size'] = str_replace('size', '', $_SESSION['size']);
				
			}
			
			//שרשור אינדקסים של צבעים
			if (strpos($keys[$i], 'color') !== false) {
				$_SESSION['color'] .= $keys[$i] . " ";
				$_SESSION['color'] = str_replace('color', '', $_SESSION['color']);
				
			}
			
		}
		
		//אם נבחר קובץ תמונה חדש - תתבצע קריאה לפעולה מתוך הבקר שמעדכנת את קובץ התמונה הקיים
		if(!$_FILES['image']['error']) {
            $img = $productController->AddImage(0);
        }

		//שימוש בפונקציה המשרשרת כמות עבור כל קומבינציה - מידה וצבע
		//התבנית נראית ככה: (מידה_צבע_כמות), כל קומבינציה מופרדת עם פסיק במחרוזת
		//הפרמטרים שנכנסים לפונקציה הם המחרוזות עם האינדקסים של מידה, צבע, וכמות
		//לאחר שהפונקציה מסתיימת - המחרוזת החדשה עם הנתונים החדשים נשמרת בתוך המשתנה
        $unit_in_stock = CreateUnitInStockString($_SESSION['size'], $_SESSION['color'], 0);
		
		//שימוש בפונקציה שמשתמשת במחרוזת גלובלית ישנה ומחרוזת חדשה ומעדכנת מחרוזת חדשה יותר בכמויות קיימות מתוך מחרוזת גלובלית ישנה
		$unit_in_stock_after_changes = ChangeAmountsAfterUpdateProduct($_SESSION['unit_in_stock'], $unit_in_stock);

		//שימוש בפעולה שמעדכנת את המוצר - מתוך הבקר
		//מחרוזת חדשה שהורכבה עבור כמות תשומש כפרמטר לפעולה
		$productController->UpdateProduct($img, $_SESSION['group'], $_SESSION['size'], $_SESSION['color'], $unit_in_stock_after_changes ,$_SESSION['product_id']);

}
#endregion

#region טופס עדכון מוצר קיים
//אחרת, יוצג דף עדכון מוצר עבור מוצר שנבחר לעדכון
else if ($_GET["page"] == "updateProduct") {

#region שליפת מוצר מבסיס נתונים
$_SESSION['product_id'] = $_GET['product_id']; // GET משתנה גלובלי מקבל מק"ט של מוצר שהועבר מתוך

//SQL הכנת פקודת
//מתאימה לתוך מחרוזת
$SQL = "SELECT * FROM products WHERE product_id = :id"; 

//שימוש בפעולה מתאימה מתוך הבקר לשם קבלת מוצר לפי המק"ט שלו
//המוצר שהתקבל נשמר בתוך האובייקט
$product = $productController->GetProductById($SQL, $_GET["product_id"]);
#endregion

#region הגדרת משתנים
//המשתנים הבאים מקבלים נתונים של מוצר בעזרת פעולות מתוך הבקר של מוצר
$tmpName = $product->getProductName();
$price = $product->getUnitPrice();
$description = $product->getItemDescription();
$img = $product->getImage();
$category = $product->getCategories();

//שימוש בפונקציה שמחזירה אינדקס של קטגוריה שנבחרה עבור המוצר
$selectedCat = GetCategoryIndex($category);

//פירוק רשימות של מגדרים, מידות, וצבעים
//המשתנים ישומשו בפונקציות מתאימות אשר יבנו תיבות סימון ותיבת 
//אפשרויות עם הנתונים שנבחרו כבר עבור המוצר
$piecesGroups = explode(" ", $product->getGroups());
$piecesSizes = explode(" ", $product->getSizes());
$piecesColors = explode(" ", $product->getColors());


$unit_in_stock = $product->getUnitInStock();
$_SESSION['unit_in_stock'] = $product->getUnitInStock();

$name = str_replace("'", "&#39;",$tmpName); //אם קיים שם מוצר עם גרש אחד - הוא יוחלף בתו אחר. כדי להימנע משיבוש של שם המוצר

$printUpdateProductForm = "";
#endregion

#region בניית טופס
//הדפסת טופס לעדכון מוצר
    $printUpdateProductForm .= "
    <section id='update'>
        <div class='container'>
			
            <div class='col-lg-10'>
                <p class='boldText form_header' >עדכון מוצר קיים</p>

                <form action='index.php?page=updateProduct' method=post enctype='multipart/form-data'>
                    <div class='form_border'>

                        <div class='form-group row'>
                            <div class='col-lg-6'>
							
								<!-- שדה שם המוצר - טקסט -->
                                <label for='productname' class='input-lg'>שם המוצר</label>
                                <input type='text' class='form-control input-lg' id='product_name' name='product_name' value='$name' required>
                            </div>

                            <div class='col-lg-6'>
							
								<!-- שדה מחיר ליחידה - מספר -->
                                <label for='unitprice' class='input-lg'>מחיר ליחידה</label> ₪
                                <input type='number' class='form-control input-lg' id='unit_price' name='unit_price' min='1' value='$price' required>
                            </div>

                        </div>

                        <div class='form-group row'>

                            <div class='col-lg-6'>
								<!-- שדה מגדר - תיבות סימון, בחירה מרובה -->
                                <label for='group' class='input-lg'>מגדר</label><br>";
								
								//שימוש בפונקציה שמשרשרת את כל המגדרים מתוך הטבלה
								//בבסיס הנתונים groups
    $printUpdateProductForm .= GroupOptionsUpdate($_SESSION['groups'],$piecesGroups);
    $printUpdateProductForm .= "</div>

                            <div class='col-lg-6'>
							
								<!-- שדה קטגוריה - בחירה מתוך רשימה -->
                                <label for='category' class='input-lg'>קטגוריה</label>
                                <select class='form-control input-lg' id='category' name='category'>";
								
								//שימוש בפונקציה שמשרשרת את כל הקטגוריות הקיימות מתוך הטבלה
								//בבסיס הנתונים categories
    $printUpdateProductForm .= CategoryOptionsUpdate($_SESSION['categories']);

    $printUpdateProductForm .= "</select>
                            </div>
                        </div>

                        <div class='form-group row'>

                            <div class='col-lg-12'>
							
								<!-- שדה תיאור המוצר - תיבת טקסט -->
                                <label for='description' class='input-lg'>תיאור המוצר</label>
                                <textarea class='form-control input-lg' rows='3' id='description' name='description' required></textarea>
                            </div>
                        </div>

                        <div class='form-group row'>
                            <div class='col-lg-12'>
							
								<!-- שדה מידה - תיבות סימון, בחירה מרובה -->
                                <label for='size' class='input-lg'>מידה</label><br>
                            </div>
                        </div>
                        <div class='form-group row'>
                            <div class='col-lg-14'>";
    $printUpdateProductForm .= SizeOptionsUpdate($_SESSION['sizes'],30,count($_SESSION['sizes'])-1, $piecesSizes);

    $printUpdateProductForm .= "</div>
                        </div>
                        
                        <div class='form-group row'>
                            <div class='col-lg-14'>";
							
							//שימוש בפונקציה שמשרשרת את כל המידות הקיימות מתוך הטבלה
							//בבסיס הנתונים sizes
							//כדי לסדר את תיבות הסימון בצורה יפה, השתמשתי בפונקציה 3 פעמים, כאשר הפרמטרים הם אינדקס התחלה ואינדקס סיום מתוך המערך
							//(יחד עם פרמטר של המערך המכיל את כל המידות הקיימות)
    $printUpdateProductForm .= SizeOptionsUpdate($_SESSION['sizes'],0,5, $piecesSizes);
    $printUpdateProductForm .= "</div>
                        </div>
                        <div class='form-group row'>
                            <div class='col-lg-14'>";
    $printUpdateProductForm .= SizeOptionsUpdate($_SESSION['sizes'],6,17, $piecesSizes);
    $printUpdateProductForm .= "</div>
                        </div>
                        <div class='form-group row'>
                            <div class='col-lg-14'>";
    $printUpdateProductForm .= SizeOptionsUpdate($_SESSION['sizes'],18,29, $piecesSizes);
    $printUpdateProductForm .= "</div>
                        </div>


                        <div class='form-group row'>
                            <div class='col-lg-12'>
							
								<!-- שדה צבע - תיבות סימון, בחירה מרובה -->
                                <label for='color' class='input-lg'>צבע</label><br>
                            </div>
                            <div class='col-lg-14'>";
							
							//שימוש בפונקציה שמשרשרת את כל הצבעים הקיימים מתוך הטבלה
							//בבסיס הנתונים colors
    $printUpdateProductForm .= ColorOptionsUpdate($_SESSION['colors'], $piecesColors);

    $printUpdateProductForm .="</div>
                        </div>

                        <div class='form-group row'>
                            <div class='col-lg-6'>
								
								<!-- שדה תמונה - בחירת קובץ מתוך המחשב -->
                                <label for='image' class='input-lg'>תמונה</label>
                                <input type='file' accept='image/jpeg' id='image' name='image'> </input>
                            </div>
                        </div>
                        
                        <br />
						
						<!-- כפתור עדכן מוצר - עדכון מוצר שהצליח מקפיץ הודעה למשתמש -->
                        <button type='submit' class='btn btn-primary btn-lg btn-block' id='update-product' name='update_product' onClick='UpdateProduct()'>עדכן מוצר</button>
                    </div>
                </form>
            </div>
        </div>
		<br />
    </section>";
	// jQuery הוספת נתונים נוספים לשדות בעזרת
    $printUpdateProductForm .= "<script type=\"text/javascript\">
		
		$(\"#description\").val(\"$description\");
		$(\"#category\").prop(\"selectedIndex\", \"$selectedCat\");
		
		</script>";

    echo $printUpdateProductForm;

    #endregion

}
#endregion
?>