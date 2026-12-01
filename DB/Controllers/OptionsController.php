<?php
/*
 Controller מחלקת
 עבור רשימת אפשרויות
 הקובץ ישתמש במודלים הבאים
 מוצר, מגדר, קטגוריה, מידה, וצבע
 האתר משתמש במחלקה זו בעת הפעלת האתר
*/

require_once 'DB/Models/ProductModel.php';
require_once 'DB/Models/GroupModel.php';
require_once 'DB/Models/CategoryModel.php';
require_once 'DB/Models/SizeModel.php';
require_once 'DB/Models/ColorModel.php';
require_once 'DB/Models/MiscModel.php';

#region הגדרת מחלקות
$productModel = new ProductModel();
$groupModel = new GroupModel();
$categoryModel = new CategoryModel();
$sizeModel = new SizeModel();
$colorModel = new ColorModel();
$miscModel = new MiscModel();
#endregion

#region הגדרת מערכים
//יצירת מערכים עם אפשרויות בחירה
$_SESSION['productNames'] = $productModel->GetProductNames(); //רשימת מוצרים
$_SESSION['groups'] = $groupModel->getGroups(); 			  //רשימת מגדרים
$_SESSION['categories'] = $categoryModel->getCategories(); 	  //רשימת קטגוריות
$_SESSION['sizes'] = $sizeModel->getSizes(); 				  //רשימת מידות
$_SESSION['colors'] = $colorModel->getColors(); 			  //רשימת צבעים
$_SESSION['colorsNames'] = $colorModel->getColorsNames();	  //רשימת שמות של צבעים
$vat = $miscModel->GetVAT("SELECT vat FROM misc");

$_SESSION['vat_value_percent'] = $vat * 0.01;
$_SESSION['vat_value'] = $vat;
$_SESSION['vat_alias'] = " AS unit_price";
$_SESSION['vat_field'] = "CEILING(unit_price*1.". $vat .")";
$_SESSION['vat_range'] = $_SESSION['vat_field'];

$_SESSION['price_report'] = $_SESSION['vat_field'] . $_SESSION['vat_alias'];

$discounts = $miscModel->GetDiscounts("SELECT endOfSeasonSaleCheckbox,endOfSeasonSaleDiscount,categoriesSaleIds,categoriesSaleDiscount FROM misc");
$_SESSION['endOfSeasonSaleDiscount'] = $discounts->getEndOfSeasonSaleDiscount();

$_SESSION['endOfSeasonSaleCheckbox'] = $discounts->getEndOfSeasonSaleCheckbox() == 'ON' ? true : false;

if($_SESSION['endOfSeasonSaleCheckbox']){

    $_SESSION['new_price'] = "CEILING((unit_price*1.". $vat .") - (unit_price*1.". $vat ."*0." . $_SESSION['endOfSeasonSaleDiscount'] . "))";
    $_SESSION['unit_price'] = $_SESSION['new_price'] . $_SESSION['vat_alias'];
}
else{
    $_SESSION['unit_price'] = $_SESSION['vat_field'] . $_SESSION['vat_alias'];
}

#endregion

?>