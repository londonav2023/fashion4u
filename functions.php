<?php
//קובץ פונקציות לשימוש בכל הדפים באתר

#region addProductForm.php פונקציות עבור קובץ ממשק

/* 1 */
//פונקציה שמשרשרת תיבות סימון של מגדר
function GroupOptions($groupItems): string {
	$groupOptionsToReturn = "";
	$i=1;
	
	//הוספת תיבות סימון של מגדרים - מתוך הטבלה
	//groups
	//שבבסיס הנתונים
	foreach ($groupItems as $value) {
		$idText = "group$i";
		$groupOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-info input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox'>
						<label for=$idText>$value</label>
				  </div>\n";
		$i++;	
	}
	return $groupOptionsToReturn;
}

/* 2 */
//פונקציה שמשרשרת אפשרויות ברשימה של קטגוריה
function CategoryOptions($categoryItems): string {
	$categoryOptionsToReturn = "";
	//הוספת רשימת אפשרויות לבחירה, מתוך הטבלה
	//categories
	//שבבסיס הנתונים
	foreach ($categoryItems as $value) {
		$categoryOptionsToReturn .= "<option>$value</option>\n";
	}
	return $categoryOptionsToReturn;
}

/* 3 */
//פונקציה שמשרשרת תיבות סימון של מידות
function SizeOptions($sizeItems, $startIndex, $endIndex): string {
	$sizeOptionsToReturn = "";
	$j=$startIndex;
	
	//הוספת תיבות סימון של מידות - מתוך הטבלה
	//sizes
	//שבבסיס הנתונים
	for ($i = $startIndex; $i <= $endIndex; $i++) {
		$idText = "size$j";
		$sizeOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-success input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox'>
						<label for=$idText>$sizeItems[$i]</label>
				  </div>\n";
		$j++;
	}
	return $sizeOptionsToReturn;
}

/* 4 */
//פונקציה שמשרשרת תיבות סימון של צבעים
function ColorOptions($colorItems): string {
	$colorOptionsToReturn = "";
	$i=1;
	
	//הוספת תיבות סימון של צבעים - מתוך הטבלה
	//colors
	//שבבסיס הנתונים
	foreach ($colorItems as $value) {
		$idText = "color$i";
		$colorOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-danger'>
					<input id=$idText name=$idText type='checkbox'>
						<label for=$idText><p class='color_select' style='background-color: #$value;'></p></label></input>
				  </div> \n";
		$i++;	
	}
	return $colorOptionsToReturn;
}
#endregion

#region  updateProductForm.php פונקציות עבור קובץ ממשק

/* 1 */
//פונקציה שמשרשרת תיבות סימון של מגדר
function GroupOptionsUpdate($groupItems, $checked): string {
	$groupOptionsToReturn = "";
	$i = 0;
	$j = 1;
	foreach ($groupItems as $key=>$value) {
		
		$idText = "group$j";
		
		if (!strcmp($key+1,$checked[$i])) {
			$groupOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-info input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox' checked>
						<label for=$idText>$value</label>
				  </div>\n";
				  $i++;
		}
		else{
		$groupOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-info input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox'>
						<label for=$idText>$value</label>
				  </div>\n";	  
		}
		$j++;	
	}
	return $groupOptionsToReturn;
}

/* 2 */
//פונקציה שמשרשרת אפשרויות ברשימה של קטגוריה
function CategoryOptionsUpdate($categoryItems): string {
	$categoryOptionsToReturn = "";
	
	foreach ($categoryItems as $value) {
		$categoryOptionsToReturn .= "<option>$value</option>\n";
	}
	return $categoryOptionsToReturn;
}

/* 3 */
//פונקציה שמשרשרת תיבות סימון של מידות
function SizeOptionsUpdate($sizeItems, $start, $end, $checked): string {
	$sizeOptionsToReturn = "";
	$j=$start;
	
	for ($i = $start; $i <= $end; $i++) {  
		$idText = "size$j";
		if(!strcmp($i,$checked[$_SESSION['index']])){
			$sizeOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-success input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox' checked>
						<label for=$idText>$sizeItems[$i]</label>
				  </div>\n";
			$_SESSION['index']++;
		}
		else{
			$sizeOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-success input-lg'>
					<input id=$idText name=$idText class='styled' type='checkbox'>
						<label for=$idText>$sizeItems[$i]</label>
				  </div>\n";
		}
		$j++;
	}
	return $sizeOptionsToReturn;
}

/* 4 */
//פונקציה שמשרשרת תיבות סימון של צבעים
function ColorOptionsUpdate($colorItems, $checked): string {
	$colorOptionsToReturn = "";
	$i = 0;
	$j = 1;
	
	foreach ($colorItems as $key=>$value) {
		$idText = "color$j";
		if(!strcmp($key+1,$checked[$i])){
			$colorOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-danger'>
					<input id=$idText name=$idText type='checkbox' checked>
						<label for=$idText><p class='color_select' style='background-color: #$value;'></p></label></input>
				  </div> \n";
		$i++;
		}
		else{
			$colorOptionsToReturn .= "<div class='checkbox checkbox-inline checkbox-danger'>
					<input id=$idText name=$idText type='checkbox'>
						<label for=$idText><p class='color_select' style='background-color: #$value;'></p></label></input>
				  </div> \n";
		}
		$j++;
	}
	return $colorOptionsToReturn;
}

/* 5 */
//פונקציה שמחזירה אינדקס של קטגוריה
//הפרמטר הוא הקטגוריה שצריך לחפש
function GetCategoryIndex($category): string {
	
	//סריקת מערך קטגוריות
	for ($i = 0 ; $i < count($_SESSION['categories']); $i++){
		//אם הקטגוריה מתוך המערך שווה לקטגוריה שצריך לחפש - יש להחזיר את האינדקס שלה
		if (!strcmp($_SESSION['categories'][$i],$category)) {
			return $i;
		}
	}
	return "ERROR!";
}

/* 6 */
//פונקציה שמשנה כמויות של קומבינציות בצורה סדרתית
function ChangeAmountsAfterUpdateProduct(string $beforeUpdate, string $afterUpdate): string {
    
	//הגדרת שני מערכים - אחד לפני שינויים והשני אחרי השינויים
	//כל מערך היה מחרוזת של כמויות של מוצר
	//שימוש בפונקציה שמפרקת מחרוזת של כמויות למערך דו מימדי
	$beforeUpdateArray = ExplodeUnitInStockString($beforeUpdate);
    $afterUpdateArray = ExplodeUnitInStockString($afterUpdate);

	//לולאה שעוברת על כל קומבינציה ומעדכנת כמות בכל קומבינציה
    for($i = 0; $i < count($beforeUpdateArray); $i++){
        $temp = ""; //משתנה זמני שמקבל תשובה מפונקציה
        $size = $beforeUpdateArray[$i][0];
        $color = $beforeUpdateArray[$i][1];
        $amount = $beforeUpdateArray[$i][2];
        $temp = ChangeAmountInCombination($afterUpdateArray, $size, $color, $amount); //שימוש בפונקציה שמשנה כמות של קומבינציה מסויימת של מוצר
    }
    $afterUpdate = ImplodeUnitInStockString(count($afterUpdateArray),$afterUpdateArray); //שימוש בפונקציה שמרכיבה מחרוזת של כמויות חדשה
    return $afterUpdate; //החזרת מחרוזת חדשה של כמויות של מוצר
}

#endregion

#region  addProduct.php  פונקציות עבור קובץ ממשק

//פונקציה שמשרשרת אינדקסים של תכונה מסויימת למחרוזת
//שני הממשקים - הוספת מוצר ועדכון מוצר, משתמשים בפונקציה זאת
function AddToString($currentElement, $wordToRemove, $stringIndexes): string {
	// wordToRemove אם
	//קיים בתוך המערך, נשאר רק האינדקס בתוך המערך ללא המילה המיותרת
	if (strpos($currentElement, $wordToRemove) !== false) {
		$stringIndexes .= $currentElement . " ";
		$stringIndexes = str_replace($wordToRemove, '', $stringIndexes);
	}
	return $stringIndexes;
}
#endregion

#region   showProduct.php, updateAmount.php פונקציות עבור 2 קבצי ממשק

//פונקציה שמשרשרת אפשרויות של רשימה של תכונה	
function OptionsCart($items): string {
	$optionsToReturn = "";
	
	foreach ($items as $value) {
		$optionsToReturn .= "<option>$value</option>\n";
	}
	return $optionsToReturn;
}
#endregion

#region  addProductForm.php, updateProductForm.php  פונקציות עבור 2 קבצי ממשק

//פונקציה שמרכיבה מחרוזת חדשה של כמויות במלאי של מוצר
function CreateUnitInStockString(string $sizeString, string $colorString, string $amount): string {
    $unitInStockCombinations = array();
    
	$sizes = explode(" ",$sizeString); //פירוק מחרוזת של מידה למערך
    $colors = explode(" ",$colorString); //פירוק מחרוזת של צבע למערך

    //לולאה שמרכיבה קומבינציות של מידה וצבע
    for ($i = 0; $i < count($sizes)-1; $i++) {
        for ($j = 0; $j < count($colors)-1; $j++) {
            $currentCombination = $sizes[$i] . "_" . $colors[$j] . "_" . $amount;
            array_push($unitInStockCombinations,$currentCombination);
        }
    }

    //הרכבת מחרוזת חדשה לכמות במלאי
    $unitInStock = implode(",", $unitInStockCombinations);
    return $unitInStock;
}
#endregion

#region  ajax.php פונקציות עבור קובץ ממשק

/* 1 */
//פונקציה שמשנה תכונה שנבחרה בטופס הוספה לסל למספר אינדקס מתאים
function ChangeAttributeToIndex(string $attribute, array $list, string $index): string {
	for ($i = 0; $i < count($list); $i++){
		//אם התכונה מתוך המערך שווה לתכונה שצריך לחפש - יש לשמור אותה בתוך המשתנה
		//ולאחר מכן, להחזיר אותה
		if (!strcmp($attribute,$list[$i])) {
			$attribute = $i + $index;	
		}			
	}
	return $attribute;
}

/* 2 */
//פונקציה שמפרקת מחרוזת של כמויות
function ExplodeUnitInStockString(string $unitInStock): array {
	//פירוק מחרוזת למערך חד מימדי
	//הורדת הסימן פסיק
	$pieces = explode(",",$unitInStock);
	$unitInStockToReturn = array();
		
	//פירוק המערך למערך דו מימדי
	//כל תת-מחרוזת הופכת להיות מערך (הורדת סימן קו תחתון)
	for ($i = 0; $i<count($pieces); $i++) {
		$unitInStockToReturn[$i] = explode("_",$pieces[$i]);
	}
	return $unitInStockToReturn; //החזרת מערך דו מימדי
}

/* 3 */
//פונקציה שמרכיבה מחרוזת של כמויות חדשה
function ImplodeUnitInStockString(int $counter, array $piecesUnitInStock): string {
	$pieces = array();
	
	//לולאה שמרכיבה מכל תת-מערך תת-מחרוזת
	for ($i = 0; $i < $counter; $i++) {
		array_push($pieces, implode("_",$piecesUnitInStock[$i]));
	}
	
	//במשתנה זה מורכבות התת-מחרוזות למחרוזת אחת
	$unitInStockToReturn = implode(",",$pieces);
	
	return $unitInStockToReturn;
}

/* 4 */
//פונקציה שמשנה כמות של קומבינציה מסויימת של מוצר
//.המערך בפרמטר הראשון עובר שינויים
//$amount הפרמטר
//.יכול להיות מספר חיובי או מספר שלילי
function ChangeAmountInCombination(array &$combinationToChange, string $size, string $color, int $amount): string {
    $foundCombination = false;
    for($i = 0; $i < count($combinationToChange) && !$foundCombination; $i++){
		//אם מידה וצבע (הפרמטרים שנשלחו לפונקציה) שווים למידה וצבע של קומבינציה שצריך לחפש
		//$amountToChange משתנה
		//מקבל את הכמות הקיימת
		
		//$newAmount ומשתנה 
		//סוכם את הכמות הקיימת וכמות אותה צריכים להוסיף
		if($size == $combinationToChange[$i][0] && $color == $combinationToChange[$i][1]){
			$amountToChange = $combinationToChange[$i][2];
			
			// $amount -נניח ו
			//הוא מספר שלילי
			$newAmount = $amountToChange + $amount;
			if ($newAmount < 0){
				//אם ההפרש קטן מ-0 : החזרת סטטוס אזל מהמלאי
				return "OUT_OF_STOCK";
			}
			//אחרת, הכמות של הקומבינציה אותה היה צריך לעדכן מתעדכנת לכמות חדשה
			else{
				$combinationToChange[$i][2] = $newAmount;
			}
			//דגל מתעדכן - יציאה מלולאה והחזרת סטטוס שהפעולה בוצעה בהצלחה
			$foundCombination = true;
		}
	}
	return "OK!";
}

/* 5 */
//פונקציה לשינוי מחרוזת המכילה כמויות של קומבינציות של אותו המוצר
//פונקציה זו קוראת לפונקציה שמעדכנת כמות של קומבינציה מסויימת
function ChangeUnitInStockAmounts(int $amount, string $size, string $color, string $unitInStockToChange): string {
	$unitInStock  = $unitInStockToChange;
	$counter = count(explode(",",$unitInStock)); //ספירת כל הקומבינציות של אותו מוצר
	$pieces2 = ExplodeUnitInStockString($unitInStock); //פירוק מחרוזת כמויות
	$message = ChangeAmountInCombination($pieces2, $size, $color, $amount); //שינוי כמות של קומבינציה - בעזרת פונקציה מתאימה
	if ($message == "OK!"){ //אם הפעולה הצליחה - הרכבת מחרוזת חדשה עם כמות חדשה של קומבינציה והמחרוזת מוחזרת
		$unitInStock = ImplodeUnitInStockString($counter, $pieces2);
		return $unitInStock;
	}
	else{ //אחרת, החזרת הודעת שגיאה
		return $message;
	}
}

#endregion

#region  showOrder.php פונקציות עבור קובץ ממשק

//פונקציה שמפרקת מחרוזת של פרטי ההזמנה
function ExplodeOrderDetailsString(string $orderDetails): array {
    //פירוק מחרוזת למערך חד מימדי
	//הורדת הסימן סולמית
	$piecesOrderDetails = explode("#",$orderDetails);
    $orderDetailsToReturn = array();

	//פירוק המערך למערך דו מימדי
	//כל תת-מחרוזת הופכת להיות מערך (הורדת סימן פסיק)
    for ($i = 0; $i<count($piecesOrderDetails); $i++) {
        $orderDetailsToReturn[$i] = explode(",",$piecesOrderDetails[$i]);
    }
    return $orderDetailsToReturn; //החזרת מערך דו מימדי
}
#endregion

#region פונקציות עבור עדכון סטטוס של מוצר

//פונקציה שמחשבת סכום של כמויות במלאי
function CalculateSumUnitInStock(ProductEntity $product) : int {
    $sumToReturn = 0;
    $unitInStock = ExplodeUnitInStockString($product->getUnitInStock() ); //פירוק מחרוזת של כמויות למערך דו מימדי
    
	//לולאה שעוברת על כל הכמויות ומתבצעת סכימה של כל כמות לסכום
	for($i = 0; $i<count($unitInStock); $i++){
        $sumToReturn += $unitInStock[$i][2];
    }
    return $sumToReturn; //החזרת הסכום של כל הכמויות
}
#endregion

#region פונקציות לשליחת הודעת דואר אלקטרוני

/* 1 */
//פונקציה ששולחת הודעת דואר אלקטרוני ללקוח אשר סיים לבצע הזמנה
function SendMailToUser(string $recipient, string $fullName, string $fullAddress, ProductController $prodController, OrderController $orderController){
    //SQL פקודת 
	//עבור החזרת כל ההזמנות מטבלת הזמנות בבסיס נתונים
	$SQL = "SELECT * FROM orders"; 

    $_SESSION['orders_list'] = array();
    $_SESSION['orders_list'] = $orderController->GetAllOrders($SQL); //שימוש בפעולה של בקר של הזמנות - הפעולה מחזירה מערך המכיל נתונים של כל ההזמנות

    $orderID = count($_SESSION['orders_list']); //ספירת כמות ההזמנות - המספר שיוצא הוא המספר של ההזמנה האחרונה
    $orderDetails = $_SESSION['orders_list'][$orderID-1]->getOrderDetails(); //שמירת מחרוזת של פרטי ההזמנה בתוך משתנה מחרוזת
    $orderArray = ExplodeOrderDetailsString($orderDetails); //שימוש בפונקציה שמפרקת מחרוזת של פרטי הזמנה - מוחזר בתוך מערך דו מימדי

    $sum = 0; //הגדרת משתנה סכום - משמש לסכימת סכום של כל המוצרים בהזמנה
    $sumVat = 0;

	//SQL פקודת 
	//עבור החזרת הנתונים של מוצר מסויים

    $SQL = "SELECT * FROM products WHERE product_id = :id";
    
	//שני המשתנים הללו יוצרים קווים של מסגרת של טבלה
	//HTML כל משתנה משורשר לתוך תגיות של
	$border = "style='border: 1px solid black;'";
    $tableTagBorder = "style='border: 1px solid black; border-collapse: collapse;'";

	//הגדרת משתנה שמכיל מחרוזת טבלה של פרטי ההזמנה
	//המחרוזת תודפס בגוף ההודעה
    $tableOrder = "<table " . $tableTagBorder .  ">
			<thead>
			  <tr>
				<th " . $border . ">
				שם המוצר</th>
				<th " . $border . ">
				מידה</th>
				<th " . $border . ">
				צבע</th>
				<th " . $border . ">
				כמות</th>
				<th " . $border . ">
				מחיר</th>
			  </tr>
			</thead> 
			<tbody>";


	//לולאה שמשרשרת פרטים של מוצרים שהוזמנו מתוך ההזמנה
    for($i = 0 ; $i < count($orderArray); $i++) {

        $product = $prodController->GetProductById($SQL, $orderArray[$i][0]); //שימוש בפעולה מתוך בקר של מוצרים - הפעולה מחזירה את פרטי המוצר שהוזמן
        
		//המשתנים הבאים מכילים את פרטי המוצר שהוזמן - שם המוצר, מידה, צבע, כמות, ומחיר עבור כמות שהוכנסה
		$productName = $_SESSION['productNames'][$orderArray[$i][0]-1];
        $size = $_SESSION['sizes'][$orderArray[$i][1]];
        $color = $_SESSION['colorsNames'][$orderArray[$i][2]-1];
        $amount = $orderArray[$i][3];
        $price = $product->getUnitPrice() * $amount; //המשתנה מכיל את הכמות של אותו מוצר כפול המחיר שלו
        $priceVat = $price + ($price * $_SESSION['vat_value_percent']);
        
		$sum += $price; //סכימת מחיר לתוך משתנה סכום
        $sumVat += $priceVat; //סכימה של מחיר המוצר עם מע''מ

		//שרשור שורה חדשה המכילה את פרטי המוצר שהוזמן לתוך מחרוזת של פרטי ההזמנה
        $tableOrder .= "<tr>
					<td " . $border . " >" . $productName . "</td>
					<td " . $border . " >" . $size . "</td>
					<td " . $border . " >" . $color . "</td>
					<td " . $border . " >" . $amount . "</td>
					<td " . $border . " >" . $price . " ₪</td>
				  </tr> ";


    }

	//לאחר שהסתיימה הלולאה
	//סגירת הטבלה עם תגית מתאימה
	//ושרשור סכום של כל המוצרים בהזמנה
    $tableOrder .= "</tbody>
              </table>
              <p>סה''כ להזמנה: " . number_format($sum) . " ₪
              <br>מע''מ: % " . number_format($_SESSION['vat_value']) . "
              <br><br><br><b><u>סה''כ לתשלום: " . number_format(ceil($sumVat)) . " ₪</u></b></p>";


    $subject = 'החשבונית שלך מהאתר Fashion4U'; //משתנה המכיל את נושא ההודעה
    $preferences = ['input-charset' => 'UTF-8', 'output-charset' => 'UTF-8']; //משתנה המכיל הגדרות קידוד של הדואר אלקטרוני - להצגה תקינה של ההודעה
    
	//משתנה זה יקבל את שני המשתנים הקודמים - לשם הגדרת נושא ההודעה
	$encodedSubject = iconv_mime_encode('Subject', $subject, $preferences);
    $encodedSubject = substr($encodedSubject, strlen('Subject: '));

	//הגדרת משתנה מחרוזת לגוף ההודעה - לתוך המחרוזת תשורשר הודעה יפה ללקוח עם טבלה המכילה את פרטי ההזמנה.
	//בנוסף, ההודעה מכילה את מספר ההזמנה ואת הכתובת למשלוח ההזמנה
    $body = "";
    $body = "<html dir='rtl'><head><meta charset='utf-8'></head><body style='text-align:right; direction:rtl;'>";
    $body .= "שלום " . $fullName;
    $body .= "תודה על ביצוע הזמנתך באתר!<br>";
    $body .= "<br>";
    $body .= "להלן פרטי הזמנה מספר ";
    $body .= $orderID;
    $body .= ":<br>";
    $body .= $tableOrder;
    $body .= "ההזמנה תישלח לכתובת: ";
    $body .= $fullAddress;
    $body .= "נציג מטעמנו ייצור איתך קשר טלפונית להשלמת ההזמנה.<br>";
    $body .= "<br>נשמח לעמוד לרשותך בכל שאלה או בקשה.";
    $body .= "<br><br><br>בברכה,";
    $body .= "<br>צוות החנות Fashion4U";
    $body .= "</body></html>";

	//הגדרת משתנה המכיל הגדרות של השולח - כתובת הדואר אלקטרוני של מנהל האתר
    //המשתנה מכיל הגדרות להצגה תקינה של ההודעה
	$headers = "From: f4u.owner@gmail.com \r\n";
    $headers .= "Reply-To: f4u.owner@gmail.com \r\n";
    $headers .= "MIME-Version: 1.0 \r\n";
    $headers .= "Content-Type: text/html; \r\n";

	//PHP שליחת הודעת דואר אלקטרוני בעזרת פונקציה של
    //הפונקציה מכילה את הפרמטרים: נמען, נושא ההודעה, גוף ההודעה, והשולח של ההודעה
	mail($recipient, $encodedSubject, $body, $headers);
}

/* 2 */
//פונקציה ששולחת הודעת דואר אלקטרוני למנהל האתר
function ContactMailToAdmin(string $fullName, string $email, string $phone, string $message){
    $subject = 'הודעה חדשה מאת ' . $fullName; //משתנה המכיל את נושא ההודעה - הנושא מכיל את השם של השולח שהוכנס בטופס יצירת קשר
    $preferences = ['input-charset' => 'UTF-8', 'output-charset' => 'UTF-8']; //משתנה המכיל הגדרות קידוד של הדואר אלקטרוני - להצגה תקינה של ההודעה
    
	//משתנה זה יקבל את שני המשתנים הקודמים - לשם הגדרת נושא ההודעה
	$encodedSubject = iconv_mime_encode('Subject', $subject, $preferences);
    $encodedSubject = substr($encodedSubject, strlen('Subject: '));

	//הגדרת משתנה מחרוזת לגוף ההודעה
    //לתוך המחרוזת תשורשר תוכן ההודעה שנקלטה מתוך הטופס של יצירת קשר
	$body = "";
    $body = "<html dir='rtl'><head><meta charset='utf-8'></head><body style='text-align:right; direction:rtl;'>";
    $body .= "קיבלת הודעה חדשה מאת " . $fullName . ".";
    $body .= "<br>כתובת דואר אלקטרוני: " . $email;
    $body .= "<br>טלפון: " . $phone;
    $body .= "<br><br>תוכן ההודעה:";
    $body .= "<br>" . $message;


	//הגדרת משתנה המכיל הגדרות של השולח - כתובת הדואר אלקטרוני של מנהל האתר
    //המשתנה מכיל הגדרות להצגה תקינה של ההודעה
    $headers = "From: f4u.owner@gmail.com \r\n";
    $headers .= "MIME-Version: 1.0 \r\n";
    $headers .= "Content-Type: text/html; \r\n";

	//PHP שליחת הודעת דואר אלקטרוני בעזרת פונקציה של
    //הפונקציה מכילה את הפרמטרים: נמען, נושא ההודעה, גוף ההודעה, והשולח של ההודעה
    //הנמען הוא גם השולח - מתבצעת שליחת הודעת דואר אלקטרוני עצמית
	mail('f4u.owner@gmail.com', $encodedSubject, $body, $headers);
}
#endregion

#region פונקציות נוספות
//פונקציה שמחזירה כפתור של חזרה לדף הקודם
function AddGoBackButton(){
    echo "<button class='btn btn-primary btn-md' onClick = 'GoBack()'>חזור לדף הקודם</button>";
}

/* 1 */
function CustomerNamesOptions($namesItems): string {
    $customerNamesOptionsToReturn = "";

    for($i = 1; $i < count($namesItems); $i++) {
        $customerNamesOptionsToReturn .= "<option>$namesItems[$i]</option>\n";
    }
    return $customerNamesOptionsToReturn;
}

/* 2 */
function CreateGroupsNamesString($groupsList): string{
    $groupsIndexes = explode(" ",$groupsList);
    $stringToReturn = "";
    for ($i = 0; $i < count($groupsIndexes)-1; $i++){
        $stringToReturn .= $_SESSION['groups'][$groupsIndexes[$i]-1];
        if($i != count($groupsIndexes)-2){
            $stringToReturn .= ", ";
        }
        if($i == count($groupsIndexes)-2){
            $stringToReturn .= ".";
        }
    }

    return $stringToReturn;
}

/* 3 */
function CountCombinationsOfProduct(array $unitInStock): int{
    $countToReturn = 0;
    for($i=0; $i<count($unitInStock); $i++){
        $countToReturn += $unitInStock[$i][2];
    }
    return $countToReturn;
}

/* 4 */
function CreateMostSoldProductSellsArray(int $mostSoldProductID, array $orders): array{
    $mostSoldProductSells = array();

    for($i = 0; $i < count($orders); $i++){
        $orderDetailsArray = ExplodeOrderDetailsString($orders[$i]->getOrderDetails());
        for($j = 0; $j < count($orderDetailsArray); $j++){
            if($orderDetailsArray[$j][0] == $mostSoldProductID){
                $sell = array();
                array_push($sell,$orderDetailsArray[$j][1],$orderDetailsArray[$j][2],$orderDetailsArray[$j][3]);
                array_push($mostSoldProductSells,$sell);
            }
            $sell = null;
        }
    }
    return $mostSoldProductSells;
}

/* 5 */
function UpdateProductSellsCounter(array $orders, int $numberOfProducts): array{
    //$productsSellsCounter = array();
    $productsSellsCounter = array_fill(0,$numberOfProducts+1, 0);
    for($i = 0; $i < count($orders); $i++){
        $orderDetailsArray = ExplodeOrderDetailsString($orders[$i]->getOrderDetails());
        for($j = 0; $j < count($orderDetailsArray); $j++){
            $currentProductID = intval($orderDetailsArray[$j][0]);
            $amountOfProduct = intval($orderDetailsArray[$j][3]);

            //$productsSellsCounter[''. $currentProductID ] = $amountOfProduct;
            /* לתקן את זה - למערך אסוציאטיבי */
            $productsSellsCounter[$currentProductID] += $amountOfProduct;
            /*                               */
        }
    }

    return $productsSellsCounter;
}

/* 6 */
function CreateArrayByStatus(array $array, string $searchValue): array
{
    $arrayToReturn = array();
    foreach($array as $object) {
        if ($object->getStatus() == $searchValue) {
            array_push($arrayToReturn, $object);
        }
    }
    return $arrayToReturn;
}

/* 7 */
function CreateArrayByCustomerID(array $array, string $searchValue): array
{
    $arrayToReturn = array();
    foreach($array as $object) {
        if ($object->getCustomerId() == $searchValue) {
            array_push($arrayToReturn, $object);
        }
    }
    return $arrayToReturn;
}

/* 8 */
function UpdateArraysForUnitInStock($unitInStock, &$inStock, &$notInStock){
    for($i = 0;$i < count($unitInStock); $i++){
        if($unitInStock[$i][2] != 0){
            array_push($inStock,$unitInStock[$i]);
        }
        else{
            array_push($notInStock,$unitInStock[$i]);
        }
    }
}

/* 9 */
function CreateKeysAssociativeArray (array $ordersToCancel): array
{
    $keysArray = array();
    for ($i = 0; $i < count($ordersToCancel); $i++) {

        $orderDetails = $ordersToCancel[$i]->getOrderDetails();
        $orderDetailsArray = ExplodeOrderDetailsString($orderDetails);
        AddKeyToArray($keysArray, $orderDetailsArray);
    }
    $keys = array_fill_keys($keysArray, array());
    ksort($keys, 1);
    return $keys;
}

/* 10 */
function AddKeyToArray(array &$keysArray ,array $orderDetails){
    for ($i = 0; $i < count($orderDetails); $i++) {
        array_push($keysArray, $orderDetails[$i][0]);
    }
}

/* 11 */
function ConvertKeysAssociativeArrayToString(array $keys): string
{
    $array_temp = array_keys($keys);
    return implode(",", $array_temp);
}

/* 12 */
function CreateUnitInStockArrayForCancelledOrders(array &$unitInStock, array $productsToUpdate){
    for ($i = 0; $i < count($productsToUpdate); $i++) {
        $key = $productsToUpdate[$i]->getProductId();
        $unitInStock[$key] = $productsToUpdate[$i]->getUnitInStock();
    }
}

/* 13 */
function UpdateStockAfterCancellingOrder(array &$unitInStockArray, array $orderDetails){
    for ($i = 0; $i < count($orderDetails); $i++) {
        $key = $orderDetails[$i][0];
        $size = $orderDetails[$i][1];
        $color = $orderDetails[$i][2];
        $amount = $orderDetails[$i][3];

        $unitInStockNew = ChangeUnitInStockAmounts($amount, $size, $color, $_SESSION['unit_in_stock_array'][$key]);
        $unitInStockArray[$key] = $unitInStockNew;
    }
}

/* 14 */
function ChangeUnitInStockAmountsAfterCancel(array $ordersToCancel){
    for ($i = 0; $i < count($ordersToCancel); $i++) {
        $orderDetails = $ordersToCancel[$i]->getOrderDetails();
        $orderDetailsArray = ExplodeOrderDetailsString($orderDetails);
        UpdateStockAfterCancellingOrder($unitInStockArray, $orderDetailsArray);
    }
}

/* 15 */
function BuildSqlAfterCancellingOrders(array $unitInStock, string $keys):string
{
    $sqlWhenThenString = "";
    $sqlElseEndWhereString = " ELSE unit_in_stock END WHERE product_id in ";
    $sqlProductIdInString = "(" . $keys . ")" ;
    $sqlStartString = "UPDATE products SET unit_in_stock = CASE";

    foreach ($unitInStock as $key=>$value) {
        $sqlWhenThenString .= " WHEN product_id = " . $key . " THEN '" . $value . "'";
    }

    $SQL = $sqlStartString . $sqlWhenThenString . $sqlElseEndWhereString . $sqlProductIdInString;
    return $SQL;
}

#endregion

?>