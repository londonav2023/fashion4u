<?php
/*
Model מחלקת
עבור משתמשים
בקובץ זה יש את הפונקציות שמבצעות פעולות מול הבסיס נתונים

 Entity -הקובץ ישתמש ב
 עבור משתמש
*/

require_once "DB/Entities/CustomerEntity.php";
require_once "DB/Entities/CustomerFullNameEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class CustomerModel extends dbClass
{
		#region פונקציות

        public function GetAllCustomers(string $param): array {
            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($param); //הכנת הפקודה
            $statement->execute();
            $customerArray = array();

            //לולאה שרצה על התוצאה של פקודת
            //SQL
            //ומחזירה כל תוצאה לתוך מערך
            while($row = $statement->fetchObject('CustomerEntity')) {
                $customerArray[] = $row;
            }

            $this->disconnect(); //התנתקות מבסיס הנתונים
            return $customerArray; //החזרת המערך
        }


		//פונקציה שמחזירה רשימה של לקוחות מבסיס נתונים
		public function GetAllCustomersNames($SQL) {

				$this->connect(); //התחברות לבסיס הנתונים
				$customersNames = array();
				$result = $this->connection->query($SQL); //הכנת הפקודה
				
				//לולאה שרצה על התוצאה של פקודת
				//SQL
				//ומחזירה כל תוצאה לתוך מערך
				while($row = $result->fetchObject('CustomerFullNameEntity')) {
						array_push($customersNames, $row->getFullName());
				}
				$this->disconnect(); //התנתקות מבסיס הנתונים
				return $customersNames; //החזרת המערך
		}
		
		
		//פונקציה שמחזירה לקוח לפי כתובת הדוא"ל שלו מבסיס נתונים		
		public function GetCustomerByEmail(string $email) : CustomerEntity {
			
			//SQL שימוש בפקודת
			//בשביל לבדוק אם משתמש קיים בטבלה בבסיס נתונים
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare("SELECT * FROM customers WHERE email = :email"); //הכנת הפקודה
			$statement->execute([':email'=>$email]);
			$result = $statement->fetchObject('CustomerEntity');
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
			//אם המשתמש נמצא - החזרת אובייקט של המשתמש שנמצא
			if ($result != null) {
				return $result;
			}
			
			//אחרת (משתמש לא נמצא) - החזרת אובייקט ריק
			else {
				$notfound = new CustomerEntity();
				
				$notfound->setEmail("not found");
				$notfound->setPassword("0");
				$notfound->setFirstName("not found");
				$notfound->setLastName("not found");
				$notfound->setAddress("not found");
				$notfound->setCity("not found");
				$notfound->setPhone(0);
				
				return $notfound;
				}
		}

        public function GetCustomerByID(string $SQL, string $customerID) : CustomerEntity {

            $this->connect();
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה
            $statement->execute([':customer_id'=>$customerID]);
            $result = $statement->fetchObject('CustomerEntity');
            $this->disconnect(); //התנתקות מבסיס הנתונים
            return $result;

        }

		
		//פונקציה שמוסיפה לקוח לטבלה בבסיס נתונים
		public function InsertCustomer(CustomerEntity $customer) {
			
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "INSERT INTO customers(email, password, first_name, last_name, address, city, phone) VALUES(?, ?, ?, ?, ?, ?, ?)";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה	
			$params = array($customer->getEmail(), $customer->getPassword(), $customer->getFirstName(), $customer->getLastName(), $customer->getAddress(), $customer->getCity(), $customer->getPhone() );
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
		}
		
		
		//פונקציה שמעדכנת לקוח בטבלה בבסיס נתונים
		public function UpdateCustomer(CustomerEntity $customer) {
			
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "UPDATE customers SET first_name = ?, last_name = ?, address = ?, city = ?, phone = ? WHERE email = ?";
			
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה	
			$params = array($customer->getFirstName(), $customer->getLastName(), $customer->getAddress(), $customer->getCity(), $customer->getPhone(), $customer->getEmail() );
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
		}

        
        //פונקציה שמעדכנת לקוח בטבלה בבסיס נתונים
        public function ChangePassword(CustomerEntity $customer) {

			// SQL הגדרת מחרוזת עבור פקודת
            $SQL = "UPDATE customers SET password = ? WHERE email = ?";

            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה
            $params = array($customer->getPassword(), $customer->getEmail() );

            $statement->execute($params); //הרצת פקודה
            $this->disconnect(); //התנתקות מבסיס הנתונים

        }
		
		#endregion

}
?>