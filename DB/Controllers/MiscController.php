<?php
require_once "DB/Models/MiscModel.php";

class MiscController
{

    public function GetVAT(): int {
        $miscModel = new MiscModel();
        $vat = $miscModel->GetVAT("SELECT vat FROM misc");
        return $vat;
    }

    public function UpdateVAT(string $SQL, int $vat){
        $miscModel = new MiscModel();
        $miscModel->UpdateVAT($SQL, $vat); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }

    public function UpdateSale(string $SQL, string $value1, int $value2, string $value3, string $value4){
        $miscModel = new MiscModel();
        $miscModel->UpdateSale($SQL, $value1, $value2, $value3, $value4); //קריאה למודל שיבצע את הפעולה בבסיס הנתונים
    }

}