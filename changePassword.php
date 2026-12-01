<?php
/*
קובץ ממשק שמטפל בהחלפת סיסמא
הקובץ מדפיס טופס החלפת סיסמא למשתמש
*/

//הכנסת קובץ מחלקה - בקר של לקוח
require_once 'DB/Controllers/CustomerController.php';

//הגדרת משתנה עבור בקר של מוצר
$customerController = new CustomerController();

//שימוש בפעולה מתוך בקר של לקוח אשר מחפשת לקוח מטבלת הלקוחות בבסיס הנתונים ומחזירה אותו למשתנה מסוג אובייקט
$customer = $customerController->GetCustomerByEmail($_SESSION['username']);

$currentPassword = $customer->getPassword(); //משתנה מקבל סיסמא מתוך האובייקט של לקוח

//הגדרת מערך מחרוזות בעל 3 איברים - איבר לכל שדה בטופס
//מערך זה עוזר להחליף את הצבעים של השדות בטופס
$fieldsToUpdate = array("","",""); 

//משתנה זה מכיל שם של מחלקה מתוך קובץ העיצוב של הפרויקט
//מחלקה זו מתוך קובץ העיצוב תשמש עבור צביעת השדות בטופס לאדום
$classToAdd = "errorField";

//משתנה זה מכיל שם של מחלקה מתוך קובץ העיצוב של הפרויקט
//מחלקה זו מתוך קובץ העיצוב תשמש עבור צביעת הודעת השגיאה באדום
$textColor = "errorText'>";
$errorCode = 0;

//'משתנה זה מקבל מחרוזת של הודעה שגיאה או אישור לאחר לחיצה על 'שמור שינויים
$errorMessage = "";

if(isset($_POST['change_password'])) {

	//אם הסיסמא הקיימת של המשתמש והסיסמא שהוכנסה בשדה סיסמא ישנה זהות - תתבצע הבדיקה הבאה
    if ($currentPassword == md5($_POST['old_password']) ) {
		
		//אם בשתי השדות סיסמא חדשה, אימות סיסמא - הסיסמאות זהות - תתבצע הבדיקה הבאה
        if($_POST['new_password'] == $_POST['confirm_password'] ){
			
			//אם הסיסמא הקיימת של המשתמש והסיסמא החדשה זהות - תודפס הודעת שגיאה מתאימה
            if($currentPassword == md5($_POST['new_password']) ){
                //צביעת כל השדות באדום
				$fieldsToUpdate[0] = $classToAdd;
                $fieldsToUpdate[1] = $classToAdd;
                $fieldsToUpdate[2] = $classToAdd;
				
                $errorMessage = "סיסמא ישנה וסיסמא חדשה זהות! הסיסמא לא שונתה"; //מחרוזת מקבלת הודעת שגיאה מתאימה
            }
			//אחרת (סיסמא חדשה ששונה מהסיסמא הקיימת) - תתבצע הבדיקה הבאה
            else {
				
				//אם הסיסמא החדשה אינה מכילה לפחות אות גדולה אחת ואות קטנה אחת (שניהם באנגלית), מספרים, והיא לפחות עם 8 תווים
				//תודפס הודעת שגיאה מתאימה
                if (!preg_match( '/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9a-zA-Z]{8,}$/', $_POST['new_password'])) {
                    //צביעת השדה השני והשלישי באדום
					$fieldsToUpdate[1] = $classToAdd;
                    $fieldsToUpdate[2] = $classToAdd;
                    $errorMessage = "הסיסמא צריכה להכיל לפחות 8 תווים בשילוב של אותיות גדולות וקטנות באנגלית ומספרים."; //מחרוזת מקבלת הודעת שגיאה מתאימה
                }
                else { //אחרת (סיסמא שעומדת בדרישות) - תתבצע החלפת סיסמא ותודפס הודעה מתאימה
                    
					//שימוש בפעולה מתוך בקר של לקוח אשר מחליפה את הסיסמא של המשתמש המחובר כרגע
					$customerController->ChangePassword($_SESSION['username']);
                    
					$errorMessage = "הסיסמא שונתה בהצלחה!"; //מחרוזת מקבלת הודעת אישור מתאימה
                    
					//משתנה יכיל שם של מחלקה מקובץ העיצוב
					//מחלקה זו צובעת את ההודעה בטופס החלפת סיסמא לכחול - כדי לציין שההחלפת סיסמא עברה בהצלחה
					$textColor = "confirmText'>";
                }
            }
        }
		
		//אחרת (סיסמא חדשה ואימות סיסמא לא זהות), תודפס הודעת שגיאה מתאימה
        else {
			//צביעת השדה השני והשלישי באדום
            $fieldsToUpdate[1] = $classToAdd;
            $fieldsToUpdate[2] = $classToAdd;
			
            $errorMessage = "הסיסמאות חייבות להיות זהות!"; //מחרוזת מקבלת הודעת שגיאה מתאימה
        }
    }

	//אחרת (סיסמא קיימת של משתמש וסיסמא ישנה לא זהות), תודפס הודעת שגיאה מתאימה
    else{
        $fieldsToUpdate[0] = $classToAdd; //צביעת השדה הראשון באדום
		
        $errorMessage = "הסיסמא הישנה אינה נכונה!"; //מחרוזת מקבלת הודעת שגיאה מתאימה
    }


}

//במשתנה זה נשמר הטופס החלפת סיסמא אשר יוצג למשתמש
//:הטופס ישתנה בהתאם למה שהמשתמש הכניס בשדות
//צביעת שדות באדום, הצגת הודעה למשתמש
$printPasswordForm =
            "<section>
				<div class='container'>
                    <div class='col-md-6'>
                        <p class='boldText form_header'>שינוי סיסמא</p>
                        <form class='form_border' action='index.php?page=changePassword' method=post>
                            
                            <div class='form-group row'>
                                <div class='col-sm-12'>
                                    <label>שם משתמש:</label>
                                </div>  
                                <div class='col-sm-12'>";
$printPasswordForm .=
                                    $_SESSION['username'] .
                                "</div>
                            </div>
                            
                            
                            
                            <div class='form-group row'>
                                <div class='col-sm-6'>
                                    <label for='old_password'>סיסמא ישנה</label>
                                    <input type='password' class='form-control input-sm ";

$printPasswordForm .= $fieldsToUpdate[0];
$printPasswordForm .=
                                    " 'id='old_password' name='old_password' placeholder='********' >
                                </div>
                            </div>

                            <div class='form-group row'>

                                <div class='col-sm-6'>
                                    <label for='new_password'>סיסמא חדשה</label>
                                    <input type='password' class='form-control input-sm ";
$printPasswordForm .= $fieldsToUpdate[1];
$printPasswordForm .=
                                    " 'id='new_password' name='new_password' placeholder='********' >
                                </div>

                            </div>

                            <div class='form-group row'>
                                <div class='col-sm-6'>
                                    <label for='confirm_password'>אימות סיסמא</label>
                                    <input type='password' class='form-control input-sm ";
$printPasswordForm .= $fieldsToUpdate[2];
$printPasswordForm .=
                                    " 'id='confirm_password' name='confirm_password' placeholder='********' >
                                </div>

                            </div>


                            <div class='form-group row'>
                                <div class='col-sm-12 boldText ";

$printPasswordForm .= $textColor . $errorMessage;
$printPasswordForm .=           "</div>
                            </div>

                            <br />
                            <button type='submit' class='btn btn-primary btn-lg' id='change_password' name='change_password'>שמור שינויים</button>
                        </form>
                    </div>
				</div>
			</section>";

echo $printPasswordForm; //הדפסת הטופס

?>