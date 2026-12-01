<?php
/*
קובץ אינדקס לקישור בין הדפים באתר
*/

#region שילוב מחלקות וקבצי עזר
//הוספת מחלקות אלה תבטיח פעילות תקינה של הדפים באתר
include "DB/Entities/OrderEntity.php";
require_once "DB/Controllers/CustomerController.php";
#endregion

#region התחלת SESSION
// מפעילה אפשרות של אתחול משתנים גלובלים - SESSION התחלת
session_start();
#endregion

#region משתני עזר
$message = "";
$customerController = new CustomerController();
#endregion

#region קישורים באתר
//אם המשתמש בחר בקישור בתוך האתר - יתבצע ניתוב אל הדף המבוקש
if(isset($_GET['page']))
{
	//קישור לדף הרצוי
	//בעזרת
	//switch case
	switch($_GET['page']):

		#region כאשר המשתמש נרשם למערכת
		case 'signup':
			if(isset($_POST['signup'])) {

                //הוספת הלקוח למערכת - בעזרת פונקציה מתאימה מתוך הבקר של
                // לקוח

				//אם שתי השדות של סיסמא זהות - תתבצע הבדיקה הבאה
                if($_POST['password'] == $_POST['password-verify'] ){
						//אם הסיסמא שנרשמה אינה מכילה אותיות גדולות וקטנות באנגלית או אורכה פחות מ- 8 תווים - תודפס הודעת שגיאה
                        if (!preg_match( '/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9a-zA-Z]{8,}$/', $_POST['password'])) {
                            $message = "<div class='boldText errorMessageText'>הסיסמא צריכה להכיל לפחות 8 תווים בשילוב של אותיות גדולות וקטנות באנגלית ומספרים.</div>";
                        }
						//אחרת, תתבצע הרשמה למערכת - הוספת לקוח חדש
                        else {

                        	$SQL = "SELECT * FROM customers";
                        	$customersList = $customerController->GetAllCustomers($SQL);

                        	if(CheckExistingCustomer($_POST['email'], $customersList)){
								//הגדרת משתנה עבור בקר של לקוח


								//שימוש בפעולה מתוך הבקר של לקוח המוסיפה לקוח חדש
								$customerController->InsertCustomer();

								//הדפסת הודעת אישור - ההרשמה הצליחה
								$message = "<div class='boldText messageText'>נרשמת בהצלחה לאתר!</div>";
                            }
                            else{
                                $message = "<div class='boldText errorMessageText'>המשתמש נרשם בעבר לאתר</div>";
							}
                        }
                }
				//אחרת, תודפס הודעת שגיאה
                else {
                    $message = "<div class='boldText errorMessageText'>הסיסמאות חייבות להיות זהות!</div>";
                }

				include 'header.php';
				echo $message; // הדפסת הודעת אישור/שגיאה
				require_once 'main.php';
				include 'footer.php';

				}
			break;
		#endregion

		#region כאשר המשתמש מתחבר למערכת
		case 'login': 
			if(isset($_POST['login'])) {
				$customerController = new CustomerController();
				
				//מציאת נתונים של הלקוח לפי כתובת האימייל שלו
				$customer = $customerController->GetCustomerByEmail($_POST["email_signin"]);
				
				//שמירת כתובת אימייל וסיסמא
				$email = $_POST['email_signin'];
				$password = $_POST['password_signin']; 


				
				//אם הכתובת אימייל וסיסמא שהוכנסו בשדות בטופס זהים לנתונים בבסיס נתונים
				//הנתונים ישמרו לצורך התחברות לאתר
				if ($email == $customer->getEmail() && md5($password) == $customer->getPassword()) {
					$_SESSION['username'] = $email;
					$_SESSION['customer_id'] = $customer->getCustomerId();
					$_SESSION['phone'] = $customer->getPhone();
					$_SESSION['full_name'] = $customer->getFirstName() . "&nbsp" . $customer->getLastName();
                    $message = "<div class='boldText messageText'>התחברת בהצלחה לאתר!</div>";
				}
				else{
                    $message = "<div class='boldText errorMessageText'>כתובת E-mail וסיסמא אינם נכונים!</div>";
				}
				include 'header.php';
				echo $message;
				if(isset($_SESSION['username'])){
					
					//אם המשתמש הוא מנהל האתר - הוא יועבר ישירות לדף הזמנות פעילות
					if($_SESSION['username'] == 'f4u.owner@gmail.com'){
						$cancelOrderFlag = true;
						require_once 'ordersAdmin.php'; //מעבר לדף הזמנות פעילות
						include 'footer.php';
					}
                    else {
                        require_once 'main.php';
                        include 'footer.php';
                    }
                }
                else {
                    require_once 'main.php';
                    include 'footer.php';
                }

			}
			break;
		#endregion

		#region כאשר משתמש מתנתק מהמערכת
		case 'logout':
				unset($_SESSION['username']); //מחיקת המשתנה השומר את כתובת האימייל
				$message = "<div class='boldText messageText'>בוצעה התנתקות מהאתר</div>";
				include 'header.php';
				echo $message; //הדפסת דף אישור שההתנתקות הצליחה
				require_once 'main.php';
				include 'footer.php';
			break;
		#endregion

		#region כאשר משתמש נכנס לדף יצירת קשר
        case 'contact':
            include 'header.php';
            require_once 'contact.php'; //מעבר לדף יצירת קשר
            include 'footer.php';
            break;
		#endregion

		#region 'כאשר מנהל לוחץ על 'הוסף מוצר
		case 'addProduct':
			include 'header.php';
			require_once 'addProduct.php'; //מעבר לדף הוספת מוצר
			include 'footer.php';
			break;
		#endregion

		#region כאשר מנהל לוחץ על 'עדכן מוצר' עבור מוצר לעדכון
		case 'updateProduct':
			include 'header.php';
			require_once 'updateProductForm.php'; //מעבר לדף עדכון מוצר
			include 'footer.php';
			break;
		#endregion

		#region כאשר מנהל לוחץ על 'עדכן כמות' עבור עדכון כמויות של מוצר
		case 'updateAmount': 
			include 'header.php';
			require_once 'updateAmount.php'; //מעבר לדף עדכון כמות
			include 'footer.php';
			break;
		#endregion

		#region כאשר מנהל מאשר מחיקה על מוצר
		case 'deleteProduct': 
			include 'header.php';
			require_once 'deleteProduct.php'; //מעבר לדף מחיקת מוצר
			include 'footer.php';
			break;
		#endregion

		#region כאשר משתמש נכנס לחנות
		case 'shop':
			include 'header.php';
			require_once 'shop.php'; //מעבר לדף החנות
			include 'footer.php';
			break;
		#endregion

		#region כאשר משתמש מעוניין לשנות את הפרטים האישיים שלו
		case 'updateDetails':
			include 'header.php';
			require_once 'updateDetails.php'; //מעבר לדף עדכון פרטים אישיים
			include 'footer.php';
			break;
		#endregion

		#region כאשר משתמש מעוניין לשנות את הסיסמא שלו
        case 'changePassword':
            include 'header.php';
            require_once 'changePassword.php'; //מעבר לדף החלפת סיסמא
            include 'footer.php';
            break;
		#endregion

		#region כאשר מנהל רוצה לעדכן או למחוק מוצר, הוא צריך לחפש קודם את המוצר
		case 'searchProduct':
			include 'header.php';
			require_once 'searchProduct.php'; //מעבר לדף חיפוש מוצר
			include 'footer.php';
			break;
		#endregion

		#region כאשר משתמש רוצה לצפות במידע נוסף על אותו המוצר
		case 'showProduct':
			include 'header.php';
			require_once 'showProduct.php'; //מעבר לדף הצגת מוצר
			include 'footer.php';
			break;
		#endregion

		#region כאשר לקוח רוצה לצפות בסל הקניות שלו
		case 'showCart':
			include 'header.php';
			require_once 'showCart.php'; //מעבר לדף סל קניות
			include 'footer.php';
			break;
		#endregion

		#region כאשר לקוח מסיים לבצע קניות ומעוניין לבצע הזמנה
		case 'order':
			include 'header.php';
			require_once 'placeOrder.php'; //מעבר לדף ביצוע הזמנה
			include 'footer.php';
			break;
		#endregion

		#region כאשר מנהל או לקוח מעוניין לצפות בהזמנות שביצע באתר
        case 'ordersList':
            include 'header.php';
            require_once 'orders.php'; //מעבר לדף רשימת הזמנות קודמות
            include 'footer.php';
            break;
		#endregion

		#region כאשר מנהל מעוניין לצפות ברשימת כל ההזמנות הפעילות באתר שביצעו הלקוחות
		case 'ordersListAdmin':
			include 'header.php';
            require_once 'ordersAdmin.php'; //מעבר לדף רשימת הזמנות פעילות
            include 'footer.php';
            break;
		#endregion

		#region כאשר מנהל או לקוח מעוניין לצפות בהזמנה כלשהי שביצע או כאשר מנהל מעוניין לצפות בהזמנה שביצע לקוח מסויים
        case 'showOrder':
            include 'header.php';
            require_once 'showOrder.php'; //מעבר לדף ביצוע הזמנה
            include 'footer.php';
            break;
		#endregion

		#region כאשר המנהל מעוניין לצפות דו"חות
        case 'reports':
            include 'header.php';
            require_once 'reports.php';
            include 'footer.php';
            break;
		#endregion

		#region כאשר המנהל רוצה להוריד את הדו"ח כקובץ
        case 'export':
            require_once 'reports.php';
            break;
		#endregion

		#region כאשר המנהל רוצה לעדכן מס ומבצעים באתר
		case 'vatDiscounts':
            include 'header.php';
            require_once 'vatDiscounts.php';
            include 'footer.php';
            break;

		#endregion
	endswitch;
}
#endregion

#region דף הבית של האתר
//אחרת, מעבר לדף הבית של האתר
else 
{	
	//:שימוש בבקר של אפשרויות
	//'טעינת רשימות עבור טופס 'הוספת מוצר' או 'עדכון מוצר
	require_once "DB/Controllers/OptionsController.php";
    $_SESSION['filterFlag'] = false;

	include 'header.php';
	require_once 'main.php'; //מעבר לדף ראשי
	include 'footer.php';
}
#endregion

#region פונקציות
//פונקציה שבודקת אם בעת ההרשמה הוכנס כתובת אימייל קיימת באתר
function CheckExistingCustomer(string $enteredEmail, array $emails){
    for($i = 0 ; $i < count($emails) ; $i++){
        if($emails[$i]->getEmail() == $enteredEmail){
            return false;
        }
    }
    return true;
}
#endregion
?>
