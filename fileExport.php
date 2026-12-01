<?php
require_once "parsecsv.lib.php";
class fileExport extends parseCSV
{
    protected $index;
    public function __construct()
    {
        parent::__construct();
        $this->setIndex(0);
    }

    public function getIndex() : int
    {
        return $this->index;
    }
    public function setIndex($i)
    {
        $this->index = $i;
    }

    public function AddNewLine(){
        $i = $this->getIndex();
        $this->data[$i++] = array();
        $this->setIndex($i);
    }

    public function AddReportType(string $reportType){
        $i = $this->getIndex();
        $this->data[$i++] = array('סוג הדוח',$reportType);
        $this->setIndex($i);
    }

    public function AddNumberOfProducts($numberOfProducts){
        $i = $this->getIndex();
        $this->data[$i++] = array('מספר המוצרים בדוח',$numberOfProducts);
        $this->setIndex($i);
    }

    public function AddMostSoldProductInformation(array $mostSoldProduct){
        $i = $this->getIndex();

        $this->data[$i++] = array('המוצר הנמכר ביותר');
        $this->data[$i++] = array('שם המוצר', $mostSoldProduct[0]);
        $this->data[$i++] = array('מקט', $mostSoldProduct[1]);
        $this->data[$i++] = array('מחיר ליחידה', $mostSoldProduct[2]);
        $this->data[$i++] = array('הכמות שנמכרה', $mostSoldProduct[3]);
        $this->data[$i++] = array('סהכ רווח מהמוצר', $mostSoldProduct[4]);

        $this->setIndex($i);
    }

    public function AddMostSoldProductDetails(array $sizes, array $colors, array $amounts, int $countArray){
        $j = $this->getIndex();
        $this->data[$j++] = array('מידה','צבע','כמות');

        for($i = 0; $i < $countArray; $i++){
            $this->data[$j++] = array($sizes[$i], $colors[$i],$amounts[$i]);
        }

        $this->setIndex($j);
    }

    public function AddOutOfStockProducts(array $id_s, array $names, array $unitPrices, int $countArray){
        $j = $this->getIndex();
        $this->data[$j++] = array('מוצרים שאזלו מהמלאי');
        $this->data[$j++] = array('מקט','שם המוצר','מחיר ליחידה');

        for($i = 0; $i < $countArray; $i++){
            $this->data[$j++] = array($id_s[$i], $names[$i],$unitPrices[$i]);
        }

        $this->setIndex($j);
    }

    public function AddStockProducts(array $stock, int $countArray){
        $k = $this->getIndex();
        $this->data[$k++] = array('מוצרים');

        for($i = 0; $i < $countArray; $i++) {
            $this->data[$k++] = array('מקט', $stock[$i][0]);
            $this->data[$k++] = array('שם המוצר', $stock[$i][1]);
            $this->data[$k++] = array('קטגוריה', $stock[$i][2]);
            $this->data[$k++] = array('מגדר', $stock[$i][3]);
            $this->data[$k++] = array('תיאור', $stock[$i][4]);
            $this->data[$k++] = array('מחיר ליחידה', $stock[$i][5]);
            $this->data[$k++] = array('כמות כוללת', $stock[$i][6]);
            $this->data[$k++] = array('סהכ מחיר', $stock[$i][7]);
            $this->data[$k++] = array();
            $this->data[$k++] = array('מידה','צבע','כמות');

            $countCombinations = count($stock[$i][8]);
            for ($j = 0; $j < $countCombinations; $j++) {
                $this->data[$k++] = array($stock[$i][8][$j], $stock[$i][9][$j], $stock[$i][10][$j]);
            }
            $this->data[$k++] = array('__________','__________','__________','__________');
        }

        $this->setIndex($k);
    }

    public function AddCustomerInformation(array $customerInformation){
        $i = $this->getIndex();
        $this->data[$i++] = array('שם הלקוח',$customerInformation[0]);
        $this->data[$i++] = array('מספר לקוח',$customerInformation[1]);
        $this->data[$i++] = array('כתובת דואר אלקטרוני',$customerInformation[2]);
        $this->data[$i++] = array('כתובת הלקוח',$customerInformation[3]);
        $this->data[$i++] = array('טלפון',$customerInformation[4]);
        $this->setIndex($i);
    }

    public function AddOrdersTable(array $ordersTable, int $countOrdersTable, string $ordersTitle){
        $j = $this->getIndex();
        $this->data[$j++] = array($ordersTitle);
        for($i = 0 ; $i < $countOrdersTable - 1; $i++){
            $this->data[$j++] = array('מספר הזמנה',$ordersTable[$i][0]);
            $this->data[$j++] = array('סטטוס הזמנה',$ordersTable[$i][1]);
            $this->data[$j++] = array('תאריך הזמנה',$ordersTable[$i][2]);
            $this->data[$j++] = array('סכום הזמנה',$ordersTable[$i][3]);
            $this->data[$j++] = array('__________','__________');
        }
        $this->data[$j++] = array('סהכ לכל ההזמנות',$ordersTable[$i]);
        $this->setIndex($j);
    }


}
?>