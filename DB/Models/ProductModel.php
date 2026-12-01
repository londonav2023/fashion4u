<?php
/*
 Model מחלקת
 עבור מוצרים
 בקובץ זה יש את הפונקציות שמבצעות פעולות מול הבסיס נתונים

 Entity -הקובץ ישתמש ב
 עבור מוצר
*/

require_once "DB/Entities/ProductEntity.php";
require_once "DB/Entities/ProductCountEntity.php";
require_once "DB/Models/dbClass.php"; //שימוש במחלקת בסיס מודל להתחברות לבסיס הנתונים

//שם המחלקה
class ProductModel extends dbClass
{
		#region פעולות
		
		//פעולה שמחזירה רשימה של מוצרים מבסיס נתונים
		public function getAllProducts(string $param) {
			$this->connect(); //התחברות לבסיס הנתונים
			$productsArray = array();
			$result = $this->connection->query($param); //הכנת הפרמטרים
			
			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
			while($row = $result->fetchObject('ProductEntity')) {
					$productsArray[] = $row;
			}
			
			$this->disconnect(); //התנתקות מבסיס הנתונים
			return $productsArray; //החזרת המערך
		}
		
		
		//פעולה שמוסיפה מוצר לטבלה בבסיס נתונים
		public function AddProduct(ProductEntity $product) {
			
			//הכנת פקודת
			//מתאימה SQL
			$SQL = "INSERT INTO products(product_name, unit_price, unit_in_stock, item_description, groups, categories, sizes, colors, image, status) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			
			//שימוש בפרמטרים - הכנסתם לתוך הפקודה
			$params = array($product->getProductName(), $product->getUnitPrice(), $product->getUnitInStock(), $product->getItemDescription(), $product->getGroups(), $product->getCategories(), $product->getSizes(), $product->getColors(), $product->getImage(), $product->getStatus());
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
		}
		
		
		//פעולה שמעדכנת מוצר מתוך הטבלה בבסיס נתונים
		public function UpdateProduct(ProductEntity $product) {
			
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "UPDATE products SET product_name = ?, unit_price = ?, unit_in_stock = ?, item_description = ?, groups = ?, categories = ?, sizes = ?, colors = ? WHERE product_id = ?";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			
			//שימוש בפרמטרים - הכנסתם לתוך הפקודה
			$params = array($product->getProductName(), $product->getUnitPrice(), $product->getUnitInStock(), $product->getItemDescription(), $product->getGroups(), $product->getCategories(), $product->getSizes(), $product->getColors(), $product->getProductID() );
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
		}
		
		
		//פעולה שמוחקת מוצר מהטבלה בבסיס נתונים
		function DeleteProduct($id) {
			
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "UPDATE products SET status = ? WHERE product_id = ?";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			
			//שימוש בפרמטרים - הכנסתם לתוך הפקודה
			$params = array("נמחק", $id);
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
		}
		
		
		//פעולה שמחזירה רשימה של כל המוצרים לפי תוצאת החיפוש
		public function GetAllProductsResults(string $SQL, string $search) {
			$searchValue = '%'. $search . '%';
			//echo $searchValue;
			
			$answer = new ProductEntity();
			$this->connect(); //התחברות לבסיס הנתונים
			$productsArray = array();
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			$statement->execute([':name'=>$searchValue]);
			
			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
			while($row = $statement->fetchObject('ProductEntity')) {
				$productsArray[] = $row;
			}
			
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
			return $productsArray; //החזרת המערך
		}
		
		
		//פעולה שמחזירה מידע על מוצר - לפי המספר שלו
		public function GetProductByID(string $SQL ,int $id): ProductEntity
		{
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			$statement->execute([':id'=>$id]); //הרצת פקודה
			$result = $statement->fetchObject('ProductEntity'); //החזרת התוצאה לתוך אובייקט
			
			$this->disconnect(); //התנתקות מבסיס הנתונים
			return $result; //החזרת האובייקט
		}
		
		
		//פעולה שמעדכנת מוצר מתוך הטבלה בבסיס נתונים
		public function UpdateUnitInStock(ProductEntity $product) {
			
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "UPDATE products SET unit_in_stock = ? WHERE product_id = ?";
			$this->connect(); //התחברות לבסיס הנתונים
			$statement = $this->connection->prepare($SQL); //הכנת הפקודה
			$params = array($product->getUnitInStock(), $product->getProductID() );
			
			$statement->execute($params); //הרצת פקודה
			$this->disconnect(); //התנתקות מבסיס הנתונים
			
		}

        public function UpdateUnitInStockAfterCancellingOrders(string $SQL) {
            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה
            $statement->execute(); //הרצת פקודה
            $this->disconnect(); //התנתקות מבסיס הנתונים
        }

		
		//פעולה שמחזירה שמות של מוצרים
        public function GetProductNames()
        {
            $this->connect(); //התחברות לבסיס הנתונים

            $productNames = array();
            $result = $this->connection->query("SELECT * FROM products");

			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
            while($row = $result->fetchObject('ProductEntity')) {
                array_push($productNames, $row->getProductName());
            }

            $this->disconnect(); //התנתקות מבסיס הנתונים
            return $productNames; //החזרת המערך
        }

		
        //פעולה שמעדכנת סטטוס של מוצר
        public function UpdateStatus(ProductEntity $product, string $status) {
            
			// SQL הגדרת מחרוזת עבור פקודת
			$SQL = "UPDATE products SET status = ? WHERE product_id = ?";
            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה
            
			//שימוש בפרמטרים - הכנסתם לתוך הפקודה
			$params = array($status, $product->getProductID() );

            $statement->execute($params); //הרצת פקודה
            $this->disconnect(); //התנתקות מבסיס הנתונים
        }

        public function UpdateStatusAfterCancellingOrder(string $SQL) {

            $this->connect(); //התחברות לבסיס הנתונים
            $statement = $this->connection->prepare($SQL); //הכנת הפקודה

            $statement->execute(); //הרצת פקודה
            $this->disconnect(); //התנתקות מבסיס הנתונים
        }

		
        //פעולה שסופרת את כל המוצרים מתוך טבלת המוצרים
        public function CountProducts(string $SQL): string
        {
            $this->connect(); //התחברות לבסיס הנתונים
            $productsCount = "";
            $result = $this->connection->query($SQL); //הכנת הפקודה
            
			//לולאה שרצה על התוצאה של פקודת
			//SQL
			//ומחזירה כל תוצאה לתוך מערך
			while($row = $result->fetchObject('ProductCountEntity')) {
               $productsCount = $row->getCount();
            }
            $this->disconnect(); //התנתקות מבסיס הנתונים
            return $productsCount; //החזרת מונה
        }
		#endregion
}
?>