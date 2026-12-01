<?php
/*
 Controller מחלקת
 עבור משתמשים
 הקובץ ישתמש במודל עבור משתמשים
*/
require_once "DB/Models/CustomerModel.php";

//שם המחלקה
class CustomerController {

	#region פעולות

	
	//פעולה להוספת לקוח
	function InsertCustomer() {
        //שמירת נתונים של לקוח מתוך השדות שבטופס
		$email = $_POST["email"];
        $password = md5($_POST["password"]);
        $first_name = $_POST["first_name"];
		$last_name = $_POST["last_name"];
		$address = $_POST["address"];
		$city = $_POST["city"];
		$phone = $_POST["phone"];
		
		//יצירת אובייקט חדש של לקוח ושמירת נתוני לקוח בתוך האובייקט
        $customer = new CustomerEntity();
		$customer->setEmail($email);
		$customer->setPassword($password);
		$customer->setFirstName($first_name);
		$customer->setLastName($last_name);
		$customer->setAddress($address);
		$customer->setCity($city);
		$customer->setPhone($phone);
		
		//שימוש בפעולה מתאימה מהמודל להוספת לקוח
		$customerModel = new CustomerModel();
		$customerModel->InsertCustomer($customer);
    }

    public function GetAllCustomers(string $SQL): array {
        $customerModel = new CustomerModel();
        $customerArray = $customerModel->GetAllCustomers($SQL);
        return $customerArray;
    }

	//פעולה שמחזירה רשימה של לקוחים	
	public function GetAllCustomersNames($SQL) : array {
		$customerModel = new CustomerModel();
		return $customerModel->GetAllCustomersNames($SQL); //שימוש בפעולה מתאימה מהמודל להחזרת מערך עם שמות של לקוחות
	}

	//פעולה שמחזירה לקוח לפי כתובת הדוא"ל שלו מבסיס נתונים		
	public function GetCustomerByEmail(string $username) : CustomerEntity {
		$email = $username;
		$customerModel = new CustomerModel();
		
		return $customerModel->GetCustomerByEmail($email); //שימוש בפעולה מתאימה מהמודל להחזרת אובייקט של לקוח
	}

    public function GetCustomerByID(string $SQL, string $customerID) : CustomerEntity {
        $customerModel = new CustomerModel();
        return $customerModel->GetCustomerByID($SQL, $customerID);
    }

	//פעולה שמעדכנת לקוח בטבלה בבסיס נתונים
	function UpdateCustomer(string $username) {
		//שמירת נתונים של לקוח מתוך השדות שבטופס
		$email = $username;
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
		$address = $_POST["address"];
		$city = $_POST["city"];
		$phone = $_POST["phone"];

		//יצירת אובייקט חדש של לקוח ושמירת נתוני לקוח בתוך האובייקט
        $customer = new CustomerEntity();
		$customer->setEmail($email);
		$customer->setFirstName($first_name);
		$customer->setLastName($last_name);
		$customer->setAddress($address);
		$customer->setCity($city);
		$customer->setPhone($phone);
		
		//שימוש בפעולה מתאימה מהמודל לעדכון לקוח
		$customerModel = new CustomerModel();
        $customerModel->UpdateCustomer($customer);
    }

    //פעולה שמעדכנת לקוח בטבלה בבסיס נתונים
    function ChangePassword(string $username) {
        //שמירת נתונים של לקוח מתוך השדות שבטופס
        $email = $username;
        $password = md5($_POST["new_password"]);


        //יצירת אובייקט חדש של לקוח ושמירת נתוני לקוח בתוך האובייקט
        $customer = new CustomerEntity();
        $customer->setEmail($email);
        $customer->setPassword($password);


        //שימוש בפעולה מתאימה מהמודל לעדכון סיסמא
        $customerModel = new CustomerModel();
        $customerModel->ChangePassword($customer);
    }
	
	#endregion
}
?>
