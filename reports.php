<?php
#region שילוב מחלקות וקבצי עזר
require_once "DB/Controllers/OrderController.php";
require_once "DB/Controllers/CustomerController.php";
require_once "DB/Controllers/ProductController.php";
require_once "fileExport.php";

include "functions.php";
#endregion

#region הגדרת קונטרולרים
$orderController = new OrderController();
$customerController = new CustomerController();
$productController = new ProductController();
#endregion

#region שליפת נתונים מטבלת לקוחות
$customersList = array();
$SQL = "SELECT * FROM customers";
$customersList = $customerController->GetAllCustomers($SQL);
#endregion

#region הגדרת משתנים

$activeProductsList = array();
$notActiveProductsList = array();

$orderDetailsArray = array();
$orderDetails = "";
$addToSQL_orders = "";
$addToSQL_products = "";
$_SESSION['sumOfStatus'] = 0;


#endregion

#region שליפת שמות מלאים של לקוחות מטבלת לקוחות
$SQL = "SELECT CONCAT(first_name, ' ' ,last_name) AS full_name FROM customers";
$_SESSION['customers'] = array(); //הגדרת מערך גלובלי

//שימוש בפעולה מתוך בקר של לקוח אשר מחזירה לתוך מערך גלובלי רשימה של כל הלקוחות הרשומים לאתר
//כל רשומה מכילה שם מלא של לקוח
$_SESSION['customers'] = $customerController->GetAllCustomersNames($SQL);
#endregion

#region ייצוא לקובץ
if(isset($_POST['export_csv_data'])) {

    global $filename;
    $filename = "report_" . date('d-m-Y') . ".csv";

//בניית קובץ חדש והעתקת נתונים אליו
    $csvExport = new fileExport();

    switch($_SESSION['report_type']){

        case 'stock':
            $csvExport->AddReportType('מלאי');
            $csvExport->AddNumberOfProducts($_SESSION['numberOfProducts']);
            $csvExport->AddNewLine();

            if ($_SESSION['mostSold']) {

                $csvExport->AddMostSoldProductInformation($_SESSION['mostSoldProduct']);
                $csvExport->AddNewLine();
                $csvExport->AddMostSoldProductDetails($_SESSION['mostSoldProduct_sizes'], $_SESSION['mostSoldProduct_colors'], $_SESSION['mostSoldProduct_amounts'], count($_SESSION['mostSoldProduct_amounts']));
                $csvExport->AddNewLine();
            }

            if ($_SESSION['outOfStock']) {
                $csvExport->AddOutOfStockProducts($_SESSION['outOfStock_id'], $_SESSION['outOfStock_name'], $_SESSION['outOfStock_unitPrice'], count($_SESSION['outOfStock_unitPrice']));
                $csvExport->AddNewLine();
            }

            $csvExport->AddStockProducts($_SESSION['stock'], count($_SESSION['stock']));
            $csvExport->AddNewLine();


            break;

        case 'orders_byCustomer':
            $csvExport->AddReportType('הזמנות לפי לקוח');
            $csvExport->AddNewLine();
            $csvExport->AddCustomerInformation($_SESSION['customerInformation']);
            $csvExport->AddNewLine();
            $csvExport->AddOrdersTable($_SESSION['ordersTable'], count($_SESSION['ordersTable']), 'הזמנות');

            break;

        case 'orders_byStatus':
            $csvExport->AddReportType('הזמנות לפי סטטוס');
            $csvExport->AddNewLine();
            if($_SESSION['all_status'] == true){
                $csvExport->AddNewLine();
                $csvExport->AddOrdersTable($_SESSION['ordersNew'], count($_SESSION['ordersNew']),'הזמנות חדשות');
                $csvExport->AddNewLine();
                $csvExport->AddNewLine();
                $csvExport->AddOrdersTable($_SESSION['ordersInProgress'], count($_SESSION['ordersInProgress']),'הזמנות בטיפול');
                $csvExport->AddNewLine();
                $csvExport->AddNewLine();
                $csvExport->AddOrdersTable($_SESSION['ordersSent'], count($_SESSION['ordersSent']),'הזמנות שסופקו');
                $csvExport->AddNewLine();
                $csvExport->AddNewLine();
                $csvExport->AddOrdersTable($_SESSION['ordersCancelled'], count($_SESSION['ordersCancelled']),'הזמנות שבוטלו');
            }
            else{
                $csvExport->AddNewLine();
                $csvExport->AddOrdersTable($_SESSION['ordersTable'], count($_SESSION['ordersTable']),'הזמנות');
            }
            break;
        default:
            break;
    }
    //if()
    //{


//}

    $csvExport->output($filename);
    exit();

    #region מחיקת משתני עזר ששימשו לבניית הדו"ח
    /*
    לבדוק איזה משתנים אפשר למחוק
    */
    #endregion


}
#endregion

#region טווח מחירים בדו"ח מלאי
if(isset($_POST['priceRange'])){
    $addToSQL_products = " WHERE " . $_SESSION['vat_field'] . " BETWEEN " . $_POST['price_shop_min'] . " AND " . $_POST['price_shop_max'];
}

#endregion

#region טווח תאריכים בדו"ח הזמנות
if(isset($_POST['rangeDates'])){

    #region הכנת פקודת SQL חדשה לטבלת הזמנות
    $temp = str_replace('/', '-', $_POST['start_date']);
    $start_date = strtotime($temp);

    $temp = str_replace('/', '-', $_POST['end_date']);
    $end_date = strtotime($temp);

    if ($start_date > $end_date)
    {
        unset($_POST['report_type']);
        echo "<script type='text/javascript'>
        alert('תאריך סיום גדול מתאריך התחלה. יש להכניס טווח תאריכים תקין!');
        </script>";
    }
    else
    {
        $oldStartDate = explode('/',$_POST['start_date']);
        $newStartDate = '\'' . $oldStartDate[2] . '/' . $oldStartDate[1]. '/' . $oldStartDate[0] . '\'';

        $oldEndDate = explode('/',$_POST['end_date']);
        $newEndDate = '\'' . $oldEndDate[2] . '/' . $oldEndDate[1]. '/' . $oldEndDate[0] . '\'';

        $addToSQL_orders = " WHERE order_date BETWEEN " . $newStartDate . " AND " . $newEndDate;
    }
    #endregion
}
#endregion

#region בניית הדו"ח
if(isset($_POST['report_type'])){

    #region שליפת נתונים מטבלת מוצרים
    $productsList = array();
    $SQL = "SELECT product_id,product_name," . $_SESSION['price_report'] . ",unit_in_stock,item_description,groups,categories,sizes,colors,image,status FROM products" . $addToSQL_products;

    //$SQL = "SELECT * FROM products" . $addToSQL_products;
    $productsList = $productController->GetAllProducts($SQL, false);
    //יצירת מערך של כל המוצרים שקיימים במלאי
    $activeProductsList = CreateArrayByStatus($productsList,'פעיל');
    #endregion

    #region שליפת נתונים מטבלת הזמנות
    $ordersList = array();
    $SQL = "SELECT order_id,customer_id,order_details,order_price,DATE_FORMAT(order_date,'%d/%m/%y &nbsp %H:%i:%s') AS order_date,DATE_FORMAT(ship_date,'%d/%m/%y &nbsp %H:%i:%s') AS ship_date,ship_address,ship_city,status FROM orders" . $addToSQL_orders;
    $ordersList = $orderController->GetAllOrders($SQL);
    #endregion

    #region דו"ח מלאי

    //אם סוג הדו"ח הוא מלאי
    if($_POST['report_type'] == 'מלאי'){

        #region הקדמה של דו"ח מלאי
        //הגדרת משתנים בוליאניים לתיבות סימון 'המוצר הנמכר ביותר'
        //ו-'מוצרים שאזלו מהמלאי'
        $_SESSION['report_type'] = 'stock';
        $_SESSION['mostSold'] = isset($_POST['mostSold']) ? true : false;
        $_SESSION['outOfStock'] = isset($_POST['outOfStock']) ? true : false;

        PrintTopFormInReport();

        #region כפתורים ייצוא לקובץ והדפס דו"ח

        echo "<div class='container' id='printarea'>
                <div class='row-lg-12'>";
        #endregion

        //כותרת של הדו"ח
        echo "<p class='boldText form_header'>דו''ח מלאי עבור החנות - Fashion4U</p>";

        //מספר המוצרים הרשומים בחנות
        $_SESSION['numberOfProducts'] = "";
        $_SESSION['numberOfProducts'] = count($productsList);
        echo "<p class='reportText'>מספר המוצרים בדו''ח: <b>" . $_SESSION['numberOfProducts'] . "</b></p>";
        #endregion

        #region המוצר הנמכר ביותר
        //בדיקה אם תיבת סימון של 'המוצר הנמכר ביותר' סומנה
        if($_SESSION['mostSold']){

            //הגדרת משתנים שיעזרו בבניית החלק הזה בדו"ח
            $productsSellsCounter = UpdateProductSellsCounter($ordersList, $_SESSION['numberOfProducts']);
            $mostSoldProductID = current(array_keys($productsSellsCounter, max($productsSellsCounter)));
            $mostSoldProductSells = CreateMostSoldProductSellsArray($mostSoldProductID, $ordersList);

            $mostSoldProduct = $productsList[$mostSoldProductID-1];
            $amountMostSoldProduct = $productsSellsCounter[$mostSoldProductID];
            $incomeFromMostSoldProduct = $mostSoldProduct->getUnitPrice() * $amountMostSoldProduct;

            $_SESSION['mostSoldProduct'] = array($mostSoldProduct->getProductName(), $mostSoldProduct->getProductId(), $mostSoldProduct->getUnitPrice(), $amountMostSoldProduct, $incomeFromMostSoldProduct);

            #region פה יש להכניס פונקציה שמדפיסה נתוני מוצר הנמכר ביותר
            PrintMostSoldProductInfo($mostSoldProduct, $amountMostSoldProduct, $incomeFromMostSoldProduct, $mostSoldProductSells);
            #endregion
        }
        #endregion

        #region מוצרים שאזלו מהמלאי
        //בדיקה אם תיבת סימון של 'מוצרים שאזלו מהמלאי' סומנה
        if($_SESSION['outOfStock']){


            //הכנת מערך למוצרים שאזלו מהמלאי
            $notActiveProductsList = CreateArrayByStatus($productsList,'לא פעיל');

            //אם קיימים מוצרים שאזלו מהמלאי - תתבצע יצירת טבלה עם הנתונים של המוצרים שאזלו מהמלאי
            if($notActiveProductsList != null) {
                //הגדרת משתנים שיעזרו בבניית טבלת מוצרים שאזלו מהמלאי
                $id_s = array();
                $names = array();
                $unitPrices = array();

                #region פה יש להכניס פונקציה שמדפיסה נתוני מוצרים שאזלו מהמלאי
                PrintOutOfStockProductsInfo($notActiveProductsList);
                #endregion

            }
            //אין מוצרים שאזלו מהמלאי - הצגת הודעה מתאימה
            else{
                echo "<p class='boldText reportText'><u>לא קיימים מוצרים שאזלו מהמלאי</u></p>";
            }

        }
        #endregion

        #region הדו"ח מלאי עצמו

        //כותרת
        echo "<p class='boldText reportText'><u>מוצרים:</u></p>";

        $_SESSION['stock'] = array();
        //לולאה פנימית שיוצרת מידע על מוצר
        for ($i = 0; $i < count($activeProductsList); $i++) {
            //הגדרת משתנים של נתוני המוצר
            $product_id = $activeProductsList[$i]->getProductID();
            $name = $activeProductsList[$i]->getProductName();
            $categories = $activeProductsList[$i]->getCategories();
            $groups = $activeProductsList[$i]->getGroups();
            $description = $activeProductsList[$i]->getItemDescription();
            $price = $activeProductsList[$i]->getUnitPrice();
            $unitInStock = ExplodeUnitInStockString($activeProductsList[$i]->getUnitInStock());
            $combinationsInStock = array();
            $combinationsOutOfStock = array();

            $image = $activeProductsList[$i]->getImage();
            $imageLocation ='./Images/' . $image;

            $countCombinationsAmount = CountCombinationsOfProduct($unitInStock);
            $sumCombinations = $countCombinationsAmount * $price;
            UpdateArraysForUnitInStock($unitInStock, $combinationsInStock, $combinationsOutOfStock);

            //הגדרת מערך עם נתוני המוצר
            //המערך יועתק כשורה לקובץ CSV

            $groupNames = CreateGroupsNamesString($groups);
            $_SESSION['stock'][$i] = array($activeProductsList[$i]->getProductID(), $activeProductsList[$i]->getProductName(), $activeProductsList[$i]->getCategories(), $groupNames,$activeProductsList[$i]->getItemDescription(),$activeProductsList[$i]->getUnitPrice(),$countCombinationsAmount,$sumCombinations,);


            //הגדרה מחדש של מערכים שיכילו נתונים של קומבינציות של מוצר
            //מערכים אלו יועתקו כמחרוזות לתוך קובץ - אם מנהל האתר בחר לייצא לקובץ
            $_SESSION['sizes_stock'] = array();
            $_SESSION['colors_stock'] = array();
            $_SESSION['amounts_stock'] = array();


            echo "<div class='report_product_container'>";
            echo "    <div class='row'>";
            #region פה יש להכניס פונקציה שמדפיסה נתוני מוצר
            PrintProductInfo($product_id, $name, $categories, $groups, $description, $price, $countCombinationsAmount, $sumCombinations, $imageLocation);
            #endregion
            echo "    </div>";

            echo "    <div class='row separate_report'>";
            if(isset($_POST['combinationsInStock'])){
                #region פה יש להכניס טבלת קומבינציות של מוצר במלאי
                PrintProductCombinationsTable($combinationsInStock, "מידות וכמויות במלאי:", $_SESSION['sizes_stock'],$_SESSION['colors_stock'],$_SESSION['amounts_stock']);
                #endregion
            }

            if(isset($_POST['combinationsOutOfStock'])) {
                if ($combinationsOutOfStock != null) {
                    #region פה יש להכניס טבלת קומבינציות של מוצר שאינם במלאי
                    PrintProductCombinationsTable($combinationsOutOfStock, "מידות וכמויות שאינם במלאי:", $_SESSION['sizes_stock'],$_SESSION['colors_stock'],$_SESSION['amounts_stock']);
                    #endregion
                }
            }
            //הוספת המערכים הנוספים (שהוגדרו לתיאור קומבינציות) כמחרוזות לתוך אותו המערך שיועתק
            //כשורה לתוך הקובץ מיוצא
            array_push($_SESSION['stock'][$i], $_SESSION['sizes_stock'], $_SESSION['colors_stock'],$_SESSION['amounts_stock']);
            unset($_SESSION['sizes_stock'],$_SESSION['colors_stock'],$_SESSION['amounts_stock']);

            echo "    </div>";
            echo "</div>";
        }

        echo "</div>";

        #endregion
    }
    #endregion

    #region דו"ח הזמנות
    //אחרת - סוג הדו"ח הוא הזמנות
    else if($_POST['report_type'] == 'הזמנות'){
        PrintTopFormInReport();
        $_SESSION['ordersTable'] = array();
        //הגדרת משתנה בוליאני לתיבת הסימון 'דוח מפורט'
        $detailedOrdersCheckbox = isset($_POST['detailedOrders']) ? true : false;

        #region הקדמה של הדו"ח הזמנות
        #region הזמנות לפי לקוח
        if($_POST['orders_type'] == 'byCustomer') {

            $_SESSION['report_type'] = 'orders_byCustomer';
            $customerID = current(array_keys($_SESSION['customers'],$_POST['customerName']) )+1;
            $selectedOrders = CreateArrayByCustomerID($ordersList, $customerID);
            //כותרת של הדו"ח
            echo "<div class='container'>
                            <div class='row-lg-12'>";

            PrintCustomerInformation_OrdersByCustomer($customersList, $ordersList);

            #endregion
        }
        #endregion

        #region הזמנות לפי סטטוס
        else{

            $_SESSION['report_type'] = 'orders_byStatus';
            //כותרת של הדו"ח
            echo "<div class='container'>
                        <div class='row-lg-12'>";
            echo "<p class='boldText form_header'>דו''ח הזמנות עבור החנות - Fashion4U</p>";

            //הסטטוס הנבחר - הכנה של משתנה או משתנים
            switch ($_POST['selectedStatus']){
                //הכל - יצירת 4 מערכים. אחד לכל סטטוס
                case 'הכל':
                    /** * **/
                    $ordersNew = CreateArrayByStatus($ordersList, 'חדשה');
                    $ordersInProgress = CreateArrayByStatus($ordersList, 'בטיפול');
                    $ordersSent = CreateArrayByStatus($ordersList, 'סופקה');
                    $ordersCancelled = CreateArrayByStatus($ordersList, 'בוטלה');
                    $_SESSION['ordersNew'] = array();
                    $_SESSION['ordersInProgress'] = array();
                    $_SESSION['ordersSent'] = array();
                    $_SESSION['ordersCancelled'] = array();
                    break;

                //לכל סטטוס אחר, שימוש באותו משתנה שיוצר את המערך
                case 'חדשה':
                    $selectedOrders = CreateArrayByStatus($ordersList, 'חדשה');
                    echo "<p class='boldText reportText'><u>הזמנות חדשות: </u></p>";

                    break;

                case 'בטיפול':
                    $selectedOrders = CreateArrayByStatus($ordersList, 'בטיפול');
                    echo "<p class='boldText reportText'><u>הזמנות בטיפול: </u></p>";

                    break;

                case 'סופקה':
                    $selectedOrders = CreateArrayByStatus($ordersList, 'סופקה');
                    echo "<p class='boldText reportText'><u>הזמנות שסופקו: </u></p>";

                    break;

                case 'בוטלה':
                    $selectedOrders = CreateArrayByStatus($ordersList, 'בוטלה');
                    echo "<p class='boldText reportText'><u>הזמנות שבוטלו: </u></p>";

                    break;

                default:
                    break;
            }
        }
        #endregion

        #region הדו"ח הזמנות עצמו

        #region דו"ח מפורט - הזמנות לפי סטטוס
        if($detailedOrdersCheckbox){
                #region אפשרות 'הכל' - דו"ח מפורט
                if($_POST['orders_type'] == 'byStatus' && $_POST['selectedStatus'] == 'הכל'){
                    $_SESSION['all_status'] = true;

                    //New orders
                    echo "<p class='boldText reportText'><u>הזמנות חדשות: </u></p>";
                    for ($i = 0; $i < count($ordersNew); $i++) {

                        echo "<div class='report_product_container'>";
                        echo "<div class='row'>";
                        PrintCustomerInformation_OrdersByStatus($ordersNew, $customersList, $i, $_SESSION['ordersNew'],'חדשה');

                        echo "</div>";

                        echo "<div class='row'>";
                        PrintDetailedOrders($ordersNew, $productsList, $i, $_SESSION['ordersNew']);

                        echo "</div>";

                        echo "</div>";

                    }
                    echo "<p class='reportText'><b>סה''כ להזמנות חדשות:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
                    array_push($_SESSION['ordersNew'],$_SESSION['sumOfStatus']);
                    $_SESSION['sumOfStatus'] = 0;

                    //Orders in progress
                    echo "<p class='boldText reportText separate_report'><u>הזמנות בטיפול: </u></p>";
                    for ($i = 0; $i < count($ordersInProgress); $i++) {
                        echo "<div class='report_product_container'>";
                        echo "<div class='row'>";
                        PrintCustomerInformation_OrdersByStatus($ordersInProgress, $customersList, $i, $_SESSION['ordersInProgress'], 'בטיפול');

                        echo "</div>";

                        echo "<div class='row'>";
                        PrintDetailedOrders($ordersInProgress, $productsList, $i, $_SESSION['ordersInProgress']);
                        echo "</div>";

                        echo "</div>";
                    }
                    echo "<p class='reportText'><b>סה''כ עבור הזמנות בטיפול:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
                    array_push($_SESSION['ordersInProgress'],$_SESSION['sumOfStatus']);
                    $_SESSION['sumOfStatus'] = 0;

                    //Sent Orders
                    echo "<p class='boldText reportText separate_report'><u>הזמנות שסופקו: </u></p>";
                    for ($i = 0; $i < count($ordersSent); $i++) {
                        echo "<div class='report_product_container'>";
                        echo "<div class='row'>";
                        PrintCustomerInformation_OrdersByStatus($ordersSent, $customersList, $i, $_SESSION['ordersSent'], 'סופקה');

                        echo "</div>";

                        echo "<div class='row'>";
                        PrintDetailedOrders($ordersSent, $productsList, $i, $_SESSION['ordersSent']);
                        echo "</div>";

                        echo "</div>";
                    }
                    echo "<p class='reportText'><b>סה''כ עבור הזמנות שסופקו:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
                    array_push($_SESSION['ordersSent'],$_SESSION['sumOfStatus']);
                    $_SESSION['sumOfStatus'] = 0;

                    //Cancelled Orders
                    echo "<p class='boldText reportText separate_report'><u>הזמנות שבוטלו: </u></p>";
                    for ($i = 0; $i < count($ordersCancelled); $i++) {
                        echo "<div class='report_product_container'>";
                        echo "<div class='row'>";
                        PrintCustomerInformation_OrdersByStatus($ordersCancelled, $customersList, $i, $_SESSION['ordersCancelled'],'בוטלה');

                        echo "</div>";

                        echo "<div class='row'>";
                        PrintDetailedOrders($ordersCancelled, $productsList, $i, $_SESSION['ordersCancelled']);
                        echo "</div>";

                        echo "</div>";
                    }
                    echo "<p class='reportText'><b>סה''כ עבור הזמנות שבוטלו:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
                    array_push($_SESSION['ordersCancelled'],$_SESSION['sumOfStatus']);
                    $_SESSION['sumOfStatus'] = 0;
                }
                #endregion

                #region כל אפשרות אחרת - דו"ח מפורט
                else{
                    $_SESSION['all_status'] = false;
                    for ($i = 0; $i < count($selectedOrders); $i++) {

                        echo "<div class='report_product_container'>";

                        echo "<div class='row'>";
                        PrintOrderIntroduction_OrdersByCustomer($selectedOrders, $customersList, $i, $_SESSION['ordersTable']);
                        echo "</div>";

                        echo "<div class='row'>";
                        PrintDetailedOrders($selectedOrders, $productsList, $i, $_SESSION['ordersTable']);
                        echo "</div>";

                        echo "</div>";

                }

                    echo "<p class='reportText'><b>סה''כ עבור כל ההזמנות:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
                    array_push($_SESSION['ordersTable'],$_SESSION['sumOfStatus']);
                    $_SESSION['sumOfStatus'] = 0;
                }
                #endregion
        }
        #endregion

        #region דו"ח מקוצר - הזמנות לפי סטטוס או לקוח
        else{

            #region אפשרות 'הכל' - דו"ח מקוצר
            if($_POST['orders_type'] == 'byStatus' && $_POST['selectedStatus'] == 'הכל'){

                $_SESSION['all_status'] = true;
                //NEW ORDERS
                if($ordersNew != null)
                {
                    echo "<p class='boldText reportText'><u>הזמנות חדשות: </u></p>";
                    PrintShortOrdersTable($ordersNew, $_SESSION['ordersNew']);
                }
                else{
                    echo "<p class='reportText'><b><u>אין הזמנות חדשות</u></b></p>";
                }

                //ORDERS IN PROGRESS
                if($ordersInProgress != null)
                {
                    echo "<p class='boldText reportText separate_report'><u>הזמנות בטיפול: </u></p>";
                    PrintShortOrdersTable($ordersInProgress, $_SESSION['ordersInProgress']);
                }
                else{
                    echo "<p class='reportText separate_report'><b><u>אין הזמנות בטיפול</u></b></p>";
                }

                //ORDERS SENT
                if($ordersSent != null)
                {
                    echo "<p class='boldText reportText separate_report'><u>הזמנות שסופקו: </u></p>";
                    PrintShortOrdersTable($ordersSent, $_SESSION['ordersSent']);
                }
                else{
                    echo "<p class='reportText separate_report'><b><u>אין הזמנות שסופקו</u></b></p>";
                }

                //ORDERS CANCELLED
                if($ordersCancelled != null)
                {
                    echo "<p class='boldText reportText separate_report'><u>הזמנות שבוטלו: </u></p>";
                    PrintShortOrdersTable($ordersCancelled, $_SESSION['ordersCancelled']);
                }
                else{
                    echo "<p class='reportText separate_report'><b><u>אין הזמנות שבוטלו</u></b></p>";
                }

            }
            #endregion

            #region כל אפשרות אחרת בדו"ח לפי סטטוס או דו"ח לפי לקוח - דו"ח מקוצר
            else{
                $_SESSION['all_status'] = false;
                PrintShortOrdersTable($selectedOrders,$_SESSION['ordersTable']);
            }
            #endregion
        }
        #endregion

        #endregion
    }
    #endregion
}
#endregion

#region טופס ליצירת דו"ח
else{
    //הדפסת טופס לדף 'הצג דוחות'
    PrintReportsForm();
}
#endregion

#region פונקציות להדפסה

#region טופס של דף דו"חות
function PrintReportsForm(){

    echo "<div class='container'>
    <div class='col-lg-6'>
        <p class='boldText form_header'>הצג דו''חות</p>
        <form class='form_border' action='index.php?page=reports' method=post enctype='multipart/form-data'>
            
            <div class='form-group row'>
                <div class='col-lg-5'>
                    <select class='form-control input-md' id='report_type' name='report_type'>
                      <option disabled selected value> -- בחר סוג דו''ח -- </option>
                      <option>מלאי</option>
                      <option>הזמנות</option>
                    </select>
                </div>
            </div>";

    echo "
            <div class='form-group row'>
                <div class='col-lg-6'>
                     <div id='stockContainer' class='reportsForm'>     
                        <input type='checkbox' name='mostSold' id='mostSold'> <label for='mostSold' class='input-md' id='mostSoldLabel'>הצג נתוני המוצר הנמכר ביותר</label><br>
                        <input type='checkbox' name='outOfStock' id='outOfStock'> <label for='outOfStock' class='input-md' id='outOfStockLabel'>הצג נתוני מוצרים שאזלו מהמלאי</label><br>
                        <input type='checkbox' name='priceRange' id='priceRange'> <label for='priceRange' class='input-md'>הצג מוצרים בטווח מחירים</label><br>
                     </div>
                </div>
                <div class='col-lg-6'>
                     <div id='stockContainer_moreOptions' class='reportsForm'>
                        <input type='checkbox' name='combinationsInStock' checked> <label for='combinationsInStock' class='input-md'>הצג מידות וכמויות במלאי</label><br>
                        <input type='checkbox' name='combinationsOutOfStock' checked> <label for='combinationsOutOfStock' class='input-md'>הצג מידות וכמויות שאינם במלאי</label><br>
                     </div>   
                    
                     
                </div>
                
            </div>
            
            <div class='form-group row'>
                <div class='col-lg-12'>
                    <div id='stockContainer_priceRange' class='reportsForm'>
                            מ-
                            <span id='slider-limit-value-min' name='slider-limit-value-min'></span>
                        
                        עד
                            <span id='slider-limit-value-max' name='slider-limit-value-max'></span>
                        
                            <input type='hidden' id='price_shop_min' name='price_shop_min' value='100'> </input>
                            <input type='hidden' id='price_shop_max' name='price_shop_max' value='500'> </input>
                                <div id='priceRangesSlider' class='noUi-target noUi-ltr noUi-horizontal mySlider'></div>
                         </div>
                </div>
            </div>
                 
            <div class='form-group row'>
                <div class='col-lg-6'>
                    <div id='ordersOptionsContainer' class='reportsForm'>
                        <input type='radio' name='orders_type' value='byCustomer' id='byCustomer'> <label class='input-md'>לפי לקוח</label> <br>
                        <input type='radio' name='orders_type' value='byStatus' id='byStatus'> <label class='input-md'>לפי סטטוס</label> <br>
                    </div>
                </div>
                <div class='col-lg-6'>
                    <div id='ordersMoreOptionsContainer' class='reportsForm'>
                        <input type='checkbox' name='detailedOrders' checked> <label for='detailedOrders' class='input-md'>הצג מידע מפורט על הזמנות</label><br>
                        <input type='checkbox' name='rangeDates' id='rangeDates'> <label for='rangeDates' class='input-md'>הצג הזמנות בטווח תאריכים</label><br>
                    </div>
                </div>
            </div>
            
            <div class='form-group row'>
                    <div class='col-lg-6'>
                        <div id='start_date' class='reportsForm'>
                            <label for='start_date' class='input-md'>מתאריך</label>
                            <div class='input-group'>
                                <div class='input-group-addon'>
                                    <i class='fa fa-calendar'>
                                    </i>
                                </div>
                                <input class='form-control' id='start_date' name='start_date' placeholder='DD/MM/YYYY' type='text'/>
                            </div>
                        </div> 
                    </div>
                    <div class='col-lg-6'>
                        <div id='end_date' class='reportsForm'>
                            <label for='end_date' class='input-md'>עד תאריך</label>
                            <div class='input-group'>
                                <div class='input-group-addon'>
                                    <i class='fa fa-calendar'>
                                    </i>
                                </div>
                                <input class='form-control' id='end_date' name='end_date' placeholder='DD/MM/YYYY' type='text'/>
                            </div>
                        </div> 
                    </div>
                </div>
            
            <div class='form-group row'>
                <div class='col-lg-5'>
                    <div id='ordersCustomerContainer' class='reportsForm'> 
                        <select class='form-control input-md' name='customerName'>";

    echo CustomerNamesOptions($_SESSION['customers']);

    echo "</select>
                    </div>
                </div>
            </div>
            
            <div class='form-group row'>
                <div class='col-lg-3'>
                    <div id='ordersStatusContainer' class='reportsForm'>
                        <select class='form-control input-md' name='selectedStatus'>
                          <option>הכל</option>
                          <option>חדשה</option>
                          <option>בטיפול</option>
                          <option>סופקה</option>
                          <option>בוטלה</option> 
                        </select>
                    </div>
                </div>
            </div>
              
            
            <div class='form-group row'>
                <div id='buttonPrint' class='reportsForm'>
                    <button type='submit' class='btn btn-primary btn-lg' id='print_report' name='print_report'>צור דו''ח</button>
                </div>
            </div>       
        </form>
        </div>
    </div>
    ";

}
#endregion

#region נתוני מוצר הנמכר ביותר
function PrintMostSoldProductInfo(ProductEntity $mostSoldProduct, int $amountMostSoldProduct, int $incomeFromMostSoldProduct, array $mostSoldProductSells){
    $_SESSION['mostSoldProduct_sizes'] = array();
    $_SESSION['mostSoldProduct_colors'] = array();
    $_SESSION['mostSoldProduct_amounts'] = array();

    echo "<p class='boldtext reportText'><u>המוצר הנמכר ביותר: </u>";

    echo "<p class='reportText'><b>שם המוצר: </b>" . $mostSoldProduct->getProductName() . ".</p>";
    echo "<p class='reportText'><b>מק''ט: </b>" . $mostSoldProduct->getProductId() . ".</p>";
    echo "<p class='reportText'><b>מחיר ליחידה: </b>" . number_format($mostSoldProduct->getUnitPrice() ) . " ₪</p>";
    echo "<p class='reportText'><b>הכמות שנמכרה: </b>" . $amountMostSoldProduct . ".</p>";
    echo "<p class='reportText'><b>סה''כ רווח מהמוצר: </b>" . number_format($incomeFromMostSoldProduct) . " ₪</p>";

    echo "<div class='row'>";
    echo "<div class='col-lg-5'>
                    <table class='table'>
                        <thead>
                          <tr>
                            <th>מידה</th>
                            <th>צבע</th>
                            <th>כמות</th>
                          </tr>
                        </thead> 
                            <tbody>";
    //בניית טבלת קומבינציות למוצר הנמכר ביותר
    for($i = 0; $i < count($mostSoldProductSells); $i++){
        echo "<tr>";
        echo	"<td>" . $_SESSION['sizes'][$mostSoldProductSells[$i][0]] . "</td>";
        echo	"<td>" . $_SESSION['colorsNames'][$mostSoldProductSells[$i][1]-1] . "</td>";
        echo	"<td>" . $mostSoldProductSells[$i][2] . "</td>";
        echo "</tr>";

        array_push($_SESSION['mostSoldProduct_sizes'],$_SESSION['sizes'][$mostSoldProductSells[$i][0]]);
        array_push($_SESSION['mostSoldProduct_colors'],$_SESSION['colorsNames'][$mostSoldProductSells[$i][1]-1]);
        array_push($_SESSION['mostSoldProduct_amounts'],$mostSoldProductSells[$i][2]);
    }

    echo "</tbody>
                    </table>
                </div></div>";
}
#endregion

#region נתוני מוצרים שאזלו מהמלאי
function PrintOutOfStockProductsInfo(array $notActiveProductsList){
    $_SESSION['outOfStock_id'] = array();
    $_SESSION['outOfStock_name'] = array();
    $_SESSION['outOfStock_unitPrice'] = array();

    //כותרת של טבלת מוצרים שאזלו מהמלאי
    echo "<p class='boldText reportText'><u>מוצרים שאזלו מהמלאי: </u></p>";
    echo "<div class='row'>";
    echo "<div class='col-lg-5'>
                        <table class='table'>
                            <thead>
                              <tr>
                                <th>מק''ט</th>
                                <th>שם המוצר</th>
                                <th>מחיר</th>
                              </tr>
                            </thead> 
                                <tbody>";
    //לולאה שבונה שורות של טבלת מוצרים שאזלו מהמלאי
    for($i = 0; $i < count($notActiveProductsList); $i++){
        echo "<tr>";
        echo	"<td>" . $notActiveProductsList[$i]->getProductID() . "</td>";
        echo	"<td>" . $notActiveProductsList[$i]->getProductName() . "</td>";
        echo	"<td>" . $notActiveProductsList[$i]->getUnitPrice() . " ₪ </td>";
        echo "</tr>";

        array_push($_SESSION['outOfStock_id'],$notActiveProductsList[$i]->getProductID() );
        array_push($_SESSION['outOfStock_name'],$notActiveProductsList[$i]->getProductName() );
        array_push($_SESSION['outOfStock_unitPrice'],$notActiveProductsList[$i]->getUnitPrice() );
    }

    echo "</tbody>
                </table>
            </div></div>";
}
#endregion

#region נתוני המוצר
function PrintProductInfo(string $product_id, string $name, string $categories, string $groups, string $description, string $price, string $countCombinationsAmount, string $sumCombinations, string $imageLocation){

echo "<div class='col-lg-5'>";
echo "<b><p class='reportText'>מק''ט: </b>" . $product_id . ".</p>";
echo "<b><p class='reportText'>שם המוצר: </b>" . $name . ".</p>";
echo "<b><p class='reportText'>קטגוריה: </b>" . $categories . ".</p>";
echo "<b><p class='reportText'>מגדר: </b>" . CreateGroupsNamesString($groups) . "</p>";
echo "<b><p class='reportText'>תיאור: </b>" . $description . "</p>";
echo "<b><p class='reportText'>מחיר ליחידה: </b>" . number_format($price) . " ₪ </p>";
echo "<b><p class='reportText'>כמות של המוצר במלאי: </b>" . $countCombinationsAmount . ".</p>";
echo "<b><p class='reportText'>סה''כ מחיר של הסחורה במלאי: </b>" . number_format($sumCombinations) . " ₪ </p>";
echo "<b><p class='reportText'>תמונה: </p></b>";
echo "<img src=$imageLocation class='img-responsive' alt='a' height='70%' width='70%'>";
echo "</div>";

}
#endregion

#region טבלת קומבינציות של מוצר
function PrintProductCombinationsTable(array $combinationsList, string $titleCombinationsList, array &$sizes, array &$colors, array &$amounts){

        echo "<div class='col-lg-5'>";
        echo "<b><p class='reportText'>" . $titleCombinationsList  . "</p></b>";
        echo "<table class='table'>
                    <thead>
                      <tr>
                        <th>מידה</th>
                        <th>צבע</th>
                        <th>כמות</th>
                      </tr>
                    </thead>
                    <tbody>";

        for($j = 0; $j < count($combinationsList); $j++){
            echo "<tr>";
            echo	"<td>" . $_SESSION['sizes'][$combinationsList[$j][0]] . "</td>";
            echo	"<td>" . $_SESSION['colorsNames'][$combinationsList[$j][1]-1] . "</td>";
            echo	"<td>" . $combinationsList[$j][2] . "</td>";
            echo "</tr>";


            array_push($sizes,$_SESSION['sizes'][$combinationsList[$j][0]]);
            array_push($colors,$_SESSION['colorsNames'][$combinationsList[$j][1]-1]);
            array_push($amounts,$combinationsList[$j][2]);

        }

        echo "</tbody>
                    </table>";
        echo "</div>";


}
#endregion

#region מידע על לקוח - הקדמה לדו"ח הזמנות לפי לקוח
function PrintCustomerInformation_OrdersByCustomer(array $customersList, array $ordersList){
    echo "<p class='boldText form_header'>דו''ח הזמנות לקוח עבור החנות - Fashion4U</p>";

    //הגדרת משתנים עבור נתונים של הלקוח
    $customerID = current(array_keys($_SESSION['customers'],$_POST['customerName']))+1;
    $customerDetails = $customersList[$customerID-1];

    $fullName = $customerDetails->getFirstName() . " " . $customerDetails->getLastName();
    $fullAddress = $customerDetails->getAddress() . ", " . $customerDetails->getCity();

    $selectedOrders = CreateArrayByCustomerID($ordersList, $customerID);

    $_SESSION['customerInformation'] = array($fullName, $customerDetails->getCustomerId(), $customerDetails->getEmail(), $fullAddress, $customerDetails->getPhone());
    #region פרטי לקוח שביצע את ההזמנות
    echo "<b><p class='reportText'>שם הלקוח: </b>" . $fullName . ".</p>";
    echo "<b><p class='reportText'>מספר לקוח: </b>" . $customerDetails->getCustomerId() . ".</p>";
    echo "<b><p class='reportText'>כתובת דואר אלקטרוני: </b>" . $customerDetails->getEmail() . "</p>";
    echo "<b><p class='reportText'>כתובת הלקוח: </b>" . $fullAddress . ". </p>";
    echo "<b><p class='reportText'>טלפון: </b>" . $customerDetails->getPhone() . "</p>";

    if($selectedOrders != null){
        echo "<p class='boldText reportText'><u>הזמנות: </u></p>";
    }
    else{
        echo "<p class='boldText reportText'><u>לקוח זה לא ביצע הזמנות עדיין</u></p>";
    }
}
#endregion

#region טבלה של הזמנות - דו"ח מקוצר
function PrintShortOrdersTable(array $ordersArray, array &$arrayToExport){

    echo "<div class='row'>";
    echo "<div class='col-lg-5'>
                    <table class='table'>
                    <thead>
                      <tr>
                        <th>מספר הזמנה</th>
                        <th>סטטוס הזמנה</th>
                        <th>תאריך הזמנה</th>
                        <th>סכום הזמנה</th>
                      </tr>
                    </thead> 
                    <tbody>";

    for ($i = 0; $i < count($ordersArray); $i++) {
        $order_id = $ordersArray[$i]->getOrderId();
        $status = $ordersArray[$i]->getStatus();
        $dateAndTime = explode(' ', $ordersArray[$i]->getOrderDate());
        $order_date = $dateAndTime[0];
        $order_price = $ordersArray[$i]->getOrderPrice();

        $arrayToExport[$i] = array($order_id,$status,$order_date,$order_price);

        echo "<tr>";
        echo	"<td>" . $order_id . "</td>";
        echo	"<td>" . $status . "</td>";
        echo	"<td>" . $order_date . "</td>";
        echo	"<td>" . number_format($order_price) . " ₪ </td>";
        echo "</tr>";
        $_SESSION['sumOfStatus'] += $order_price;
    }
    echo
        "</tbody>
                    </table>";
    echo "<p class='reportText'><b>סה''כ לכל ההזמנות:</b> " . number_format($_SESSION['sumOfStatus']) . " ₪ </p>";
    array_push($arrayToExport, $_SESSION['sumOfStatus']);
    $_SESSION['sumOfStatus'] = 0;
    echo "</div>";
    echo "</div>";

}
#endregion

#region מידע על לקוח בהזמנה - דו"ח הזמנות לפי סטטוס
function PrintCustomerInformation_OrdersByStatus(array $ordersArray, array $customersList, int $i, array &$arrayToExport, string $statusName){
    $order_id = $ordersArray[$i]->getOrderId();
    $customerDetails = $customersList[$ordersArray[$i]->getCustomerId()-1];

    $customer_name = $customerDetails->getFirstName() . " " . $customerDetails->getLastName();
    $customer_id = $customerDetails->getCustomerId();
    $email = $customerDetails->getEmail();

    $order_date = $ordersArray[$i]->getOrderDate();
    $ship_date = "הזמנה לא סופקה עדיין.";
    $fullAddress = $ordersArray[$i]->getShipAddress() . ", " . $ordersArray[$i]->getShipCity();

    $orderDate_export = str_replace('&nbsp', ',', $order_date);
    $arrayToExport[$i] = array();
    array_push($arrayToExport[$i], $order_id, $statusName, $orderDate_export);

    echo "<div class='col-lg-5'>";
    echo "<b><p class='reportText'>מספר הזמנה: </b>" . $order_id . ".</p>";
    echo "<b><p class='reportText'>שם הלקוח: </b>" . $customer_name . ".</p>";
    echo "<b><p class='reportText'>מספר לקוח: </b>" . $customer_id . ".</p>";
    echo "<b><p class='reportText'>כתובת דואר אלקטרוני: </b>" . $email . "</p>";
    echo "<b><p class='reportText'>תאריך הזמנה: </b>" . $order_date . "</p>";
    echo "<b><p class='reportText'>תאריך המשלוח: </b>" . $ship_date . "</p>";
    echo "<b><p class='reportText'>כתובת למשלוח הזמנה: </b>" . $fullAddress . "</p>";
    echo "</div>";
}
#endregion

#region מידע על הזמנה - דו"ח הזמנות
function PrintDetailedOrders(array $ordersArray, array $productsList, int $i, array &$arrayToExport){
    $orderDetails = ExplodeOrderDetailsString($ordersArray[$i]->getOrderDetails());
    $order_price = $ordersArray[$i]->getOrderPrice();

    echo "<div class='col-lg-5'>
                    <p class='boldText reportText'><u>פרטי הזמנה:</u></p>
                        <table class='table'>
                            <thead>
                              <tr>
                                <th>שם המוצר</th>
                                <th>מידה</th>
                                <th>צבע</th>
                                <th>כמות</th>
                                <th>מחיר</th>
                              </tr>
                            </thead> 
                            <tbody>";

    for($j = 0; $j < count($orderDetails); $j++){
        $product = $productsList[$orderDetails[$j][0]-1];

        echo "<tr>";
        echo	"<td>" . $_SESSION['productNames'][$orderDetails[$j][0]-1] . "</td>";
        echo	"<td>" . $_SESSION['sizes'][$orderDetails[$j][1]] . "</td>";
        echo	"<td>" . $_SESSION['colorsNames'][$orderDetails[$j][2]-1] . "</td>";
        echo	"<td>" . $orderDetails[$j][3] . "</td>";
        echo	"<td>" . $product->getUnitPrice() . " ₪ </td>";
        echo "</tr>";

    }
    $_SESSION['sumOfStatus'] += $order_price;
    echo "</tbody>
			      </table>";
    echo "<p class='reportText'><b>סה''כ להזמנה:</b> " . number_format($order_price) . " ₪ </p>";
    echo "</div>";
    array_push($arrayToExport[$i],$order_price);
}
#endregion

#region מידע על הלקוח - הזמנות לפי לקוח
function PrintOrderIntroduction_OrdersByCustomer(array $selectedOrders, array $customersList, int $i, array &$arrayToExport){
    $order_id = $selectedOrders[$i]->getOrderId();
    $order_date = $selectedOrders[$i]->getOrderDate();
    $orderDate_export = str_replace('&nbsp', ',', $order_date);
    $ship_date =  $selectedOrders[$i]->getShipDate() != "00/00/00 &nbsp 00:00:00" ? $selectedOrders[$i]->getShipDate() : "הזמנה לא סופקה עדיין.";
    $fullAddress = $selectedOrders[$i]->getShipAddress() . ", " . $selectedOrders[$i]->getShipCity();
    $orderDetails = ExplodeOrderDetailsString($selectedOrders[$i]->getOrderDetails());
    $order_price = $selectedOrders[$i]->getOrderPrice();
    echo "<div class='col-lg-5'>";
    echo "<b><p class='reportText'>מספר הזמנה: </b>" . $order_id . ".</p>";

    //By customer
    if($_POST['orders_type'] == 'byCustomer'){
        $status = $selectedOrders[$i]->getStatus();
        echo "<b><p class='reportText'>סטטוס הזמנה: </b>" . $status . ".</p>";
    }
    //By status
    else{
        $customerDetails = $customersList[$selectedOrders[$i]->getCustomerId()-1];
        $customer_name = $customerDetails->getFirstName() . " " . $customerDetails->getLastName();
        $customer_id = $customerDetails->getCustomerId();
        $email = $customerDetails->getEmail();
        echo "<b><p class='reportText'>שם הלקוח: </b>" . $customer_name . ".</p>";
        echo "<b><p class='reportText'>מספר לקוח: </b>" . $customer_id . ".</p>";
        echo "<b><p class='reportText'>כתובת דואר אלקטרוני: </b>" . $email . "</p>";
    }
    /******/
    $arrayToExport[$i] = array();
    array_push($arrayToExport[$i], $order_id, $selectedOrders[$i]->getStatus(),$orderDate_export);
    /*****/
    echo "<b><p class='reportText'>מועד ההזמנה: </b>" . $order_date . "</p>";
    echo "<b><p class='reportText'>מועד המשלוח: </b>" . $ship_date . "</p>";
    echo "<b><p class='reportText'>כתובת למשלוח הזמנה: </b>" . $fullAddress . "</p>";


    echo "</div>";
}
#endregion

#region הכפתורים המופיעים בתחילת הדף לפני הדו''ח
function PrintTopFormInReport(){
    echo "<div style='float: right;'>
        <form action=index.php?page=export method='post' id='noprint' style='text-align: right;clear:left;'>
        <button type='submit' id='export_csv_data' name='export_csv_data' value='Export to CSV' class='btn btn-primary'>ייצוא לקובץ</button>
        <a href='javascript:window.print()' class='btn btn-primary' role='button' onclick='removeButtons()'>הדפס דו''ח</a>
        </form></div>&nbsp";
    AddGoBackButton();
}
#endregion
#endregion

?>