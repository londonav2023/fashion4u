<?php

require_once "DB/Entities/VatEntity.php";
require_once "DB/Entities/DiscountsEntity.php";
require_once "DB/Models/dbClass.php";

class MiscModel extends dbClass
{
    public function GetVAT($SQL): int {
        $this->connect(); //התחברות לבסיס הנתונים
        $result = $this->connection->query($SQL); //הכנת הפקודה

        $row = $result->fetchObject('VatEntity');
        $vat = $row->getVAT();

        $this->disconnect(); //התנתקות מבסיס הנתונים
        return $vat; //החזרת המערך
    }

    public function UpdateVAT(string $SQL, int $vat){
        $this->connect(); //התחברות לבסיס הנתונים
        $statement = $this->connection->prepare($SQL); //הכנת הפקודה
        $params = array($vat);
        $statement->execute($params); //הרצת פקודה
        $this->disconnect(); //התנתקות מבסיס הנתונים
    }

    public function GetDiscounts($SQL): DiscountsEntity {
        $this->connect(); //התחברות לבסיס הנתונים
        $result = $this->connection->query($SQL); //הכנת הפקודה

        $discountsEntity = $result->fetchObject('DiscountsEntity');

        $this->disconnect(); //התנתקות מבסיס הנתונים
        return $discountsEntity; //החזרת האובייקט
    }

    public function UpdateSale(string $SQL, string $value1, int $value2, string $value3, string $value4){
        $this->connect(); //התחברות לבסיס הנתונים
        $statement = $this->connection->prepare($SQL); //הכנת הפקודה
        $params = array($value1, $value2, $value3, $value4);
        $statement->execute($params); //הרצת פקודה
        $this->disconnect(); //התנתקות מבסיס הנתונים
    }
}