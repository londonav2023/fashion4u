<?php
/*
קובץ ממשק שמטפל בעדכון פרטים אישיים
הקובץ מדפיס טופס עדכון פרטים אישיים של המשתמש
*/

//הכנסת קובץ מחלקה - בקר של לקוח
require_once 'DB/Controllers/CustomerController.php';

//אם המשתמש הרשום לחץ על כפתור עדכן חשבון - יתבצע עדכון פרטים אישיים
if(isset($_POST['update_account'])) {
	
	//הגדרת משתנה עבור בקר של מוצר
	$customerController = new CustomerController();	
	
	//שימוש בפעולה מתוך בקר של לקוח אשר מעדכנת את הפרטים האישיים של הלקוח
	$customerController->UpdateCustomer($_SESSION['username']);
		
}

//אחרת, יוצג הטופס לעדכון פרטים אישיים
else if ($_GET['page'] == 'updateDetails') {

//הגדרת משתנה עבור בקר של מוצר
$customer = new CustomerController();

$customername = $_SESSION['username']; //שמירת שם לקוח בתוך משתנה

//שימוש בפעולה אשר מחפשת לקוח קיים לפי כתובת האימייל שלו ומחזירה אובייקט המכיל פרטי הלקוח
$customer = $customer->GetCustomerByEmail($_SESSION['username']);

//הגדרת משתנים שיעזרו בבניית הטופס
$first_name = $customer->getFirstName();
$last_name = $customer->getLastName();
$email = $customer->getEmail();
$address = $customer->getAddress();
$city = $customer->getCity();
$phone = $customer->getPhone();

//הצגת נתונים קיימים של משתמש
echo "
    <!-- טופס עדכון פרטים -->
			<section>
				<div class='container'>
                    <div class='col-md-6'>
                        <p class='boldText form_header'>עדכון פרטים אישיים</p>
                        <form class='form_border' action='index.php?page=updateDetails' method=post>
							
                            <div class='form-group row'>
                                
								<!-- שדה שם פרטי - שדה טקסט -->
								<div class='col-sm-6'>
                                    <label for='first_name'>שם פרטי</label>
                                    <input type='text' class='form-control input-sm' id='first_name' name='first_name' value='$first_name' required>
                                </div>

                                <!-- שדה שם משפחה - שדה טקסט -->
								<div class='col-sm-6'>
                                    <label for='last_name'>שם משפחה</label>
                                    <input type='text' class='form-control input-sm' id='last_name' name='last_name' value='$last_name' required>
                                </div>
                            </div>

                            <div class='form-group row'>
							
								<!-- שדה כתובת - שדה טקסט -->
                                <div class='col-sm-12'>
                                    <label for='address'>כתובת</label>
                                    <input type='text' class='form-control input-sm' id='address' name='address' value='$address' required>
                                </div>
                            </div>

                            <div class='form-group row'>
                                
								<!-- שדה עיר - שדה טקסט -->
								<div class='col-sm-6'>
                                    <label for='city'>עיר</label>
                                    <input type='text' class='form-control input-sm' id='city' name='city' value='$city' required>
                                </div>

								<!-- שדה טלפון - שדה מספר -->
                                <div class='col-sm-6'>
                                    <label for='phone'>טלפון</label>
                                    <input type='number' class='form-control input-sm' id='phone' name='phone' value='$phone' required>
                                </div>
                            </div>

                            <br />
							
							<!-- כפתור עדכן חשבון -->
                            <button type='submit' class='btn btn-primary btn-lg btn-block' id='update_account' name='update_account'>עדכן חשבון</button>
                        </form>
                    </div>
				</div>
			</section>";

}
?>