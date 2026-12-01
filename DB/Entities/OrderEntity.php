<?php

/*
Entity מחלקה
עבור הזמנות
*/
class OrderEntity
{
	#region משתנים
	protected $order_id;		//מספר הזמנה
	protected $customer_id;		//מספר לקוח
	protected $order_details;	//פרטי הזמנה
	protected $order_price;	//סכום הזמנה
	protected $order_date;		//תאריך הזמנה
	protected $ship_date;		//תאריך משלוח
	protected $ship_address;	//כתובת למשלוח
	protected $ship_city;		//עיר למשלוח
	protected $status;			//מצב הזמנה
	protected $vat;             //מע''מ
    #endregion
		
	#region תכונות
		/* 1 */
		#region מספר הזמנה
		public function getOrderId() : int
		{
			return $this->order_id;
		}
		public function setProductId($id)
		{
			$this->order_id = $id;
		}
		#endregion
		
		/* 2 */
		#region מספר לקוח
		public function getCustomerId() : int
		{
			return $this->customer_id;
		}
		public function setCustomerId($customer_id)
		{
			$this->customer_id = $customer_id;
		}
		#endregion
		
		/* 3 */
		#region פרטי הזמנה
		public function getOrderDetails() : string
		{
			return $this->order_details;
		}
		public function setOrderDetails($order_details)
		{
			$this->order_details = $order_details;
		}
		#endregion
		
		/* 4 */
		#region מחיר הזמנה
		public function getOrderPrice() : int
		{
			return $this->order_price;
		}
		public function setOrderPrice($order_price)
		{
			$this->order_price = $order_price;
		}
		#endregion
		
		/* 5 */
		#region תאריך הזמנה
		public function getOrderDate() : string
		{
			return $this->order_date;
		}
		public function setOrderDate($order_date)
		{
			$this->order_date = $order_date;
		}
		#endregion
		
		/* 6 */
		#region תאריך משלוח
		public function getShipDate() : string
		{
			return $this->ship_date;
		}
		public function setShipDate($ship_date)
		{
			$this->ship_date = $ship_date;
		}
		#endregion
		
		/* 7 */
		#region כתובת למשלוח
		public function getShipAddress() : string
		{
			return $this->ship_address;
		}
		public function setShipAddress($ship_address)
		{
			$this->ship_address = $ship_address;
		}
		#endregion
		
		/* 8 */
		#region עיר למשלוח
		public function getShipCity() : string
		{
			return $this->ship_city;
		}
		public function setShipCity($ship_city)
		{
			$this->ship_city = $ship_city;
		}
		#endregion
		
		/* 9 */
		#region מצב ההזמנה
		public function getStatus() : string
		{
			return $this->status;
		}
		public function setStatus($status)
		{
			$this->status = $status;
		}
		#endregion

        /* 10 */
        #region מע''מ
        public function getVat() : int
        {
            return $this->vat;
        }
        public function setVat($vat)
        {
            $this->vat = $vat;
        }
        #endregion
	#endregion
	
	#region שיטות
		#region toString()
		public function toString() {
			return $this->getOrderId() . ' ' . $this->getCustomerId() . ' ' . $this->getOrderDetails() . ' ' . $this->getOrderPrice() . ' ' . $this->getOrderDate() . ' ' . $this->getShipDate() . ' ' . $this->getShipAddress() . ' ' . $this->getShipCity() . ' ' . $this->getStatus() . ' ' . $this->getVat() . "<br>";
		}
		#endregion
	#endregion
}
 ?>