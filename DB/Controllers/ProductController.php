<?php
/*
 Controller מחלקת
 עבור מוצרים
 הקובץ ישתמש במודל עבור מוצרים
*/
require_once "DB/Models/ProductModel.php";

//שם המחלקה
class ProductController {

	#region פעולות

	//פעולה שמוסיפה מוצר לטבלה בבסיס נתונים
	public function AddProduct($image, $groups, $sizes, $colors, $amount, $notActiveFlag) {
        
		//הגדרת משתנים שיכילו נתונים שנשלחו מתוך הטופס עצמו
		$productName = $_POST["product_name"];
        $price = $_POST["unit_price"];
        $description = $_POST["description"];
		$categories = $_POST["category"];
		$imageName = $image;

		//הגדרת אובייקט חדש של מוצר שיכיל את כל הנתונים שנשמרו במשתנים הקודמים
        $product = new ProductEntity();
		$product->setProductName($productName);
		$product->setUnitPrice($price);
		$product->setUnitInStock($amount);
		$product->setItemDescription($description);
		
		//משתנים אלה של האובייקט יכילו מחרוזות של אינדקסים
		$product->setGroups($groups);
		$product->setCategories($categories);
		$product->setSizes($sizes);
		$product->setColors($colors);
		
		//משתנה יכיל שם של תמונה
		$product->setImage($imageName);

		if($notActiveFlag) {
            $product->setStatus("לא פעיל");
		}
		else {
		$product->setStatus("פעיל");
        }

		$productModel = new ProductModel();
		$productModel->AddProduct($product); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }

	//פעולה שמעדכנת מוצר מתוך הטבלה בבסיס נתונים
	public function UpdateProduct($image, $groups, $sizes, $colors, $amount, $id) {
        $productName = $_POST["product_name"];
        $price = $_POST["unit_price"];
        $description = $_POST["description"];
		$categories = $_POST["category"];
		$imageName = $image;

        $product = new ProductEntity();
		$product->setProductId($id);
		$product->setProductName($productName);
		$product->setUnitPrice($price);
		$product->setUnitInStock($amount);
		$product->setItemDescription($description);
		$product->setGroups($groups);
		$product->setCategories($categories);
		$product->setSizes($sizes);
		$product->setColors($colors);
		$product->setImage($imageName);
		
		$productModel = new ProductModel();
        $productModel->UpdateProduct($product); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }

	//פעולה שמוחקת מוצר מהטבלה בבסיס נתונים
    public function DeleteProduct($id) {
        $productModel = new ProductModel();
        $productModel->DeleteProduct($id); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }
	
	//פעולה שמחזירה מידע על מוצר - לפי המספר שלו
    public function GetProductById(string $SQL, int $product_id) : ProductEntity {
		$productModel = new ProductModel();
		$product = $productModel->GetProductById($SQL ,$product_id);
		return $product;
	}

	//פעולה שמחזירה רשימה של מוצרים מבסיס נתונים
	public function GetAllProducts(string $SQL, bool $search) {
		$productModel = new ProductModel();
			
		//אם הדגל פעיל - פעולת חיפוש מוצר
		if ($search == true){
			return $productModel->GetAllProductsResults($SQL, $_POST['product_name']); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
		}
			
		else{
			return $productModel->getAllProducts($SQL); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
		}
			
	}

	//פעולה שמוסיפה תמונה לשרת ומחזירה את שם הקובץ
	public function AddImage($updateFlag) : string {
        $tmpName = $_FILES['image']['tmp_name'];

        $SQL = "SELECT COUNT(*) AS 'count' FROM products";
        $countProducts = $this->CountProducts($SQL);
        $imageName = 'product' . ($countProducts+$updateFlag);
        $image = $imageName . ".jpg";
        $imageLocation = "./images/" . $image;

        if(file_exists($imageLocation)){
            unlink($imageLocation);
        }
        move_uploaded_file($tmpName, $imageLocation);
        $this->ResizeImage($image);

        return $image;
	}

	//פעולה שמקטינה גודל של תמונה
	public function ResizeImage($image){
        $imageLocation = $_SERVER['DOCUMENT_ROOT'] . "/fashion4u-NEW/images/" . $image;
        $imageToResize = new Imagick($imageLocation);
        $imageProps = $imageToResize->getImageGeometry();
        $newWidth = $imageProps['width'];
        $newHeight = $imageProps['height'];
        $finalWidth = 700;
        $finalHeight = 520;

        while ($newHeight > 520){
            $widthToFit = $newWidth / 2;
            $heightToFit = $newHeight / 2;
            $imageToResize->scaleImage($widthToFit, $heightToFit);
            //$imageToResize->writeImage($imageLocation);
            $imageProps = $imageToResize->getImageGeometry();
            $newWidth = $imageProps['width'];
            $newHeight = $imageProps['height'];
        }

        $imageAfterChange = new Imagick();
        $imageAfterChange->newImage($finalWidth, $finalHeight, 'white', 'jpg' );
        $offsetX = (int)($finalWidth  / 2) - (int)($newWidth  / 2);
        $offsetY = (int)($finalHeight / 2) - (int)($newHeight / 2);
        $imageAfterChange->compositeImage( $imageToResize, imagick::COMPOSITE_OVER, $offsetX, $offsetY );
        $imageAfterChange->writeImage( $imageLocation);
	}

	//פעולה שמעדכנת כמויות של קומבינציות של מוצר
	public function UpdateUnitInStock($amount, $id) {
		$product = new ProductEntity();
		$product->setProductId($id);
		$product->setUnitInStock($amount);
		$productModel = new ProductModel();
		$productModel->UpdateUnitInStock($product); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
	
	}

    public function UpdateUnitInStockAfterCancellingOrders($SQL) {
        $productModel = new ProductModel();
        $productModel->UpdateUnitInStockAfterCancellingOrders($SQL); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }

	//פעולה שמעדכנת סטטוס של מוצר
	public function UpdateStatus(string $product_id){
		$SQL = "SELECT * FROM products WHERE product_id = :id";

		$product = new ProductEntity();
        $productModel = new ProductModel();
		$product = $this->GetProductById($SQL, $product_id);
        
		//שימוש בפונקציה אשר סוכמת כמויות של כל הקומבינציות של המוצר
		$sumUnitInStock = CalculateSumUnitInStock($product);
		$status = "";

		//אם הסכום שווה לאפס - הסטטוס יהיה לא פעיל
        if($sumUnitInStock == 0){
			$status = 'לא פעיל';
		}
		//אחרת, הסטטוס יהיה פעיל
		else{
            $status = 'פעיל';
		}

        $productModel->UpdateStatus($product, $status); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
	}

    public function UpdateStatusAfterCancellingOrder(string $SQL){

        $productModel = new ProductModel();
        $productModel->UpdateStatusAfterCancellingOrder($SQL); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }



	//פעולה שסופרת מוצרים בטבלת מוצרים
    public function CountProducts(string $SQL): string
    {
        $productModel = new ProductModel();
        return $productModel->CountProducts($SQL); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }



#endregion
}
?>
