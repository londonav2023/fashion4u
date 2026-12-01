<?php
/*
קובץ ממשק המציג את המוצרים בחנות
*/

//הכנסת קובץ מחלקה - בקר של מוצר
require_once "DB/Controllers/ProductController.php";

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include 'functions.php';

//הגדרת משתנה עבור בקר של מוצר
$productController = new ProductController();

//דגל של חיפוש יהיה לא פעיל בתור ברירת מחדל - הדף יכיל רוב הזמן מוצרים לפי מגדר או קטגוריה מהסרגל בחלק העליון של האתר
$search = false;

//הגדרת מחרוזת לסטטוס
//מחרוזת תאפשר הצגת מוצרים במלאי - עבור משתמש לא רשום ולקוח
$statusProduct = "'פעיל'"; 
$stringGroup = "";
$stringSize = "";
$stringColor = "";

//הגדרת משתנה בורר - המספר ישתנה בהתאם לנתונים שנבחרו בשדות מידה וצבע
$sqlConnectAnd=0;

$startStringSQL = "SELECT product_id,product_name," . $_SESSION['unit_price']  . ",unit_in_stock,item_description,groups,categories,sizes,colors,image,status FROM products ";
//$startStringSQL = "SELECT * FROM products ";

//אם מנהל האתר מחובר למערכת - מחרוזת של סטטוס
//תאפשר הצגת מוצרים במלאי ושאינם במלאי
//רק מנהל האתר יכול לצפות במוצרים שאינם במלאי
if (isset($_SESSION['username']) ){
    if ($_SESSION['username'] == 'f4u.owner@gmail.com'){
        $statusProduct =  "'%פעיל'";
    }
}

//כאשר נבחר מגדר או קטגוריה בסרגל בחלק העליון של האתר
// switch case בעזרת
// $SQL משתנה מחרוזת
// יכיל את המחרוזת המתאימה
// ומשתנה גלובלי יכיל מחרוזת של שם הקטגוריה - ישמש יותר מאוחר לעבודה עם פילטרים
switch($_GET['cat']):
	
	/* כל המקרים האלה הם מגדרים שונים בסרגל - גברים, נשים, וילדים */
	case 'men': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND groups=1";
        $_SESSION['category_selected'] = 'men';
			break;
			
	case 'women': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND groups=2";
        $_SESSION['category_selected'] = 'women';
			break;
			
	case 'kids': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND (groups=3 OR groups=4)";
        $_SESSION['category_selected'] = 'kids';
			break;
	
	/* כל המקרים האלה עם קטגוריות לבחירה מתוך האפשרות לפי קטגוריה בסרגל */
	case 'shirts': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND (categories='חולצות קצרות' OR categories='חולצות פולו' OR categories='חולצות פלנל' OR categories='חולצות פלנל' OR categories='חולצות ארוכות' OR categories='בייסיק')";
			break;
			
	case 'shorts': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND (categories='גינס' OR categories='מכנסיים קצרים' OR categories='מכנסיים ארוכים')";
			break;
			
	case 'swimsuits': $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND categories='בגדי ים'";
			break;

	/* מקרה זה ישמש עבור הפעלת פילטרים על מוצרים בחנות */
    case 'filter' : 
	
					//$SQL במקרה זה, משתנה מחרוזת
					//:יכיל את הפרמטרים הבאים
					//סטטוס, מגדר, קטגוריה, מידה, צבע, טווח מחירים
					
					//שרשור סטטוס של מוצרים
					$SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND ";

					//שרשור מגדר מתאים למוצרים
                    switch($_SESSION['category_selected']):
                        case 'men':
                            $stringGroup = "groups=1 AND ";
                            break;
                        case 'women':
                            $stringGroup = "groups=2 AND ";
                            break;
                        case 'kids':
                            $stringGroup = "(groups=3 OR groups=4) AND ";
                            break;
                    endswitch;
                    $SQL .= $stringGroup;
                    
					//שרשור קטגוריה שנבחרה למוצרים
					$SQL .= "categories= '" . $_POST['category_shop'] . "' AND ";
                    
					//בשני התנאים הבאים - צריך לבדוק אם האפשרות 'הכל' נבחרה
					//אפשרות שונה מהכל - שרשור מידה וצבע שנבחרו
					if($_POST['size_shop'] != 'הכל'){
                        $size = ChangeAttributeToIndex($_POST['size_shop'], $_SESSION['sizes'], 0);
                        $stringSize .= "sizes LIKE '%" . $size . "%' ";
                        $sqlConnectAnd= 1; //'משתנה בורר יהיה 1 - רק מידה שונה מ-'הכל
                    }
                    if($_POST['color_shop'] != 'הכל'){
                        $color = ChangeAttributeToIndex($_POST['color_shop'], $_SESSION['colorsNames'], 1);
                        $stringColor .= "colors LIKE '%" . $color . "%' ";
                        if($sqlConnectAnd > 0)
                        {
                            $sqlConnectAnd= 2; //'משתנה בורר יהיה 2 - מידה וצבע שונות מ-'הכל
                        }
                        else{
                            $sqlConnectAnd= 3; //'משתנה בורר יהיה 3 - רק צבע שונה מ-'הכל
                        }
                    }
					
					//שרשור מידה או צבע או שניהם שנבחרו למוצרים
                    switch($sqlConnectAnd):
                        case 1:
                            $SQL .= $stringSize. "AND ";
                            break;
                        case 2:
                            $SQL .= $stringSize . "AND " . $stringColor . "AND ";
                            break;
                        case 3:
                            $SQL .= $stringColor. "AND ";
                            break;
                    endswitch;
					
					//שרשור טווח מחירים עבור המוצרים
					$SQL .= $_SESSION['vat_field'] . " BETWEEN " . $_POST['price_shop_min'] . " AND " . $_POST['price_shop_max'];
					
					//משתנה גלובלי של דגל פילטרים יהיה פעיל - לא יוצג כפתור חזור לדף הקודם בדף הצג מוצר
					$_SESSION['filterFlag'] = true;

            break;
			
	/* מקרה זה ישמש עבור חיפוש מוצר לפי שם מוצר */
	default: $SQL = $startStringSQL . "WHERE status LIKE " . $statusProduct . " AND product_name LIKE :name";
			 $search = true;
			break;
endswitch;
/* switch case סוף */

//שימוש בפעולה מתוך בקר של מוצר אשר יוצרת טבלה של מוצרים - בכל שורה בטבלה יש 4 מוצרים

//public function CreateOverviewTable(string $SQL, bool $search) : string {
    $counter = 1; //הגדרת מונה, המונה משמש לסידור יפה של המוצרים בדף - 4 מוצרים בכל שורה

    $productsList = $productController->GetAllProducts($SQL, $search);
    $productStatus = "";
    $productsTable = "";

    //אם הדגל אינו פעיל - תצוגת מוצרים של חנות לפי מגדר או קטגוריה
    //(סרגל פילטרים יוצג בדף של חנות (כאשר לא בוצע חיפוש
    if($search == false){
        $productsTable .= "<div class='shopNav'>
		    <form action='index.php?page=shop&cat=filter' method=post enctype='multipart/form-data'>
				<div class='form-group row'>
					<label for='category_shop' class='input-md align-right'>קטגוריה</label>
					<div class='col-sm-2'>
						<select class='form-control input-sm align-left' id='category_shop' name='category_shop'>";
        $productsTable .= OptionsCart($_SESSION['categories']);
        $productsTable .= "</select>
					</div>
					<label for='size_shop' class='input-md align-right'>מידה</label>
					<div class='col-sm-2'>
						<select class='form-control input-sm align-left' id='size_shop' name='size_shop'>";
        $productsTable .= "<option>הכל</option>" . OptionsCart($_SESSION['sizes']);
        $productsTable .= "</select>
					</div>
					<label for='color_shop' class='input-md align-right'>צבע</label>
					<div class='col-sm-2'>
						<select class='form-control input-sm align-left' id='color_shop' name='color_shop'>";
        $productsTable .= "<option>הכל</option>" . OptionsCart($_SESSION['colorsNames']);
        $productsTable .= "</select>
					</div>
				</div>
				<div class='form-group row'>
					<label for='price_shop' class='input-md align-right'>מחיר</label>
					<br>
					מ-
					<span id='slider-limit-value-min' name='slider-limit-value-min'></span>
					
					עד
					<span id='slider-limit-value-max' name='slider-limit-value-max'></span>
					
					
					<input type='hidden' id='price_shop_min' name='price_shop_min' value='100'> </input>
					<input type='hidden' id='price_shop_max' name='price_shop_max' value='500'> </input>
					
					<button type='submit' class='btn btn-info btn-lg shopButton' id='update_shop' name='update_shop'>עדכן</button>
					
					<br><br>
					<div id='slider' class='noUi-target noUi-ltr noUi-horizontal mySlider'></div>
				</div>
			</form>
	
	
			</div>";
    }

    //אם מערך אובייקטים של מוצרים אינו ריק - ישורשרו תמונות של מוצרים עם שמות ומחירים
    if($productsList != null) {
        $productsTable .= "<section>
            <div class='container' style='margin-top:0px;'>
				<div class='row'>";

        foreach ($productsList as $key => $value) {
            //בכל שורה יש 4 פריטים
            if ($counter > 1) {
                if ($counter % 4 == 1) {
                    $productsTable .= "</div>
							<div class='row'>";
                }
            }

            $id = $value->getProductId();
            $name = $value->getProductName();
            $price = $value->getUnitPrice();
            $image = $value->getImage();
            $imageLocation = './Images/' . $image;

            if ($value->getStatus() == 'לא פעיל') {
                $productStatus = 'inActive';
            } else {
                $productStatus = 'active';
            }

            $productsTable .= "<div class='col-xs-12 col-sm-6 col-md-3'>
				<div class='col-item'>
					<div class='photo'>
						<img class=$productStatus src=$imageLocation class='img-responsive' alt='a' />";

            if ($value->getStatus() == 'לא פעיל')
                $productsTable = $productsTable . "<h2>לא במלאי</h2>";


            $productsTable .= "
					</div>
					<div class='info'>
						<div class='row'>
							<div class='price col-md-6'>
								<h5> $name</h5>
								<h5 class='price-text-color'> " . number_format($price) . " ₪</h5>
							</div>
							<div class='rating hidden-sm col-md-6'>
								
							</div>
						</div>";

            //אם הדגל פעיל - בוצע חיפוש
            //:על כל מוצר שמוצג בדף יהיו האפשרויות הבאות עבור מנהל האתר
            //עדכן מוצר, עדכן כמות, מחק מוצר
            if ($search == true) {
                $productsTable .= "
							<div class='btn-toolbar' role='toolbar'>
								<div class='btn-group btn-group-sm btn-group-justified btn-group-fill-height'>
								  <a href='index.php?page=updateProduct&product_id=$id' class='btn btn-info' role='button'>
									<strong>עדכן מוצר</strong><br>
								  </a>
								  <a href='index.php?page=updateAmount&product_id=$id' class='btn btn-info' role='button'>
									<strong>עדכן כמות</strong><br>
								  </a>
								  <a href='#' onclick='ShowConfirm($id)' class='btn btn-info' role='button'>
									<strong>מחק מוצר</strong><br>
								  </a>
								</div>
						  </div>";
            }

            //אחרת, נבחר מגדר או קטגוריה
            //על כל מוצר שמוצג בדף תהיה רק האפשרות: הצג מוצר
            else {

                $productsTable .= "
							<div class='btn-toolbar' role='toolbar'>
								<div class='btn-group btn-group-md btn-group-justified btn-group-fill-height'>
								  <a href='index.php?page=showProduct&product_id=$id' class='btn btn-default btn-info' role='button'>
									<strong>הצג מוצר</strong><br>
								  </a>
								</div>
						  </div>";

            }

            $productsTable .= "<div class='clearfix'>
							</div>
						</div>
					</div>
				</div>";
            $counter++;
        }

        $productsTable .= "</div></section>";
    }
    else {
        $productsTable .= "<p class='boldText cartSum'>אין מוצרים להצגה</p>";
    }

    //return $result;
//}

//$prodTables = $prodController->CreateOverviewTable($SQL, $search);

echo $productsTable; //הדפסת הטבלה של המוצרים

//default אם המקרה שנבחר למעלה הוא
//יוצג כפתור חזור לדף הקודם - חיפוש מוצר לפי שם
if($_GET['cat'] == ''){
    echo "<br><br> &nbsp &nbsp" . AddGoBackButton();
}

?>