<?php

/*
Entity מחלקה
עבור לקוחות
*/

class CustomerEntity
{
	#region משתנים
	protected $customer_id; //מספר לקוח
	protected $email; 		//כתובת דואר אלקטרוני
	protected $password; 	//סיסמא
	protected $first_name; 	//שם פרטי
	protected $last_name; 	//שם משפחה
	protected $address; 	//כתובת
	protected $city; 		//עיר
	protected $phone; 		//מספר טלפון
	#endregion
		
	#region תכונות
		/* 1 */
		#region מספר לקוח
		public function getCustomerId() : int
		{
			return $this->customer_id;
		}
		public function setCustomerId($id)
		{
			$this->customer_id = $id;
		}
		#endregion
		
		/* 2 */
		#region כתובת דואר אלקטרוני
		public function getEmail() : string
		{
			return $this->email;
		}
		public function setEmail($email)
		{
			$this->email = $email;
		}
		#endregion
		
		/* 3 */
		#region סיסמא
		public function getPassword() : string
		{
			return $this->password;
		}
		public function setPassword($password)
		{
			$this->password = $password;
		}
		#endregion
		
		/* 4 */
		#region שם פרטי
		public function getFirstName() : string
		{
			return $this->first_name;
		}
		public function setFirstName($name)
		{
			$this->first_name = $name;
		}
		#endregion
		
		/* 5 */
		#region שם משפחה
		public function getLastName() : string
		{
			return $this->last_name;
		}
		public function setLastName($name)
		{
			$this->last_name = $name;
		}
		#endregion
		
		/* 6 */
		#region כתובת מגורים
		public function getAddress() : string
		{
			return $this->address;
		}
		public function setAddress($address)
		{
			$this->address = $address;
		}
		#endregion
		
		/* 7 */
		#region עיר
		public function getCity() : string
		{
			return $this->city;
		}
		public function setCity($city)
		{
			$this->city = $city;
		}
		#endregion
		
		/* 8 */
		#region מספר טלפון
		public function getPhone() : int
		{
			return $this->phone;
		}
		public function setPhone($phone)
		{
			$this->phone = $phone;
		}
		#endregion
		
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getCustomerId() . ' ' . $this->getPassword() . ' ' . $this->getFirstName() . ' ' . $this->getLastName() . ' ' . $this->getAddress() . ' ' . $this->getCity() . ' ' . $this->getPhone() . ' ' . $this->getEmail() . "<br>";
		}
		#endregion
	#endregion
}
 ?>