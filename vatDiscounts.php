<?php
require_once "DB/Controllers/MiscController.php";
include "functions.php";
$miscController = new MiscController();
$checked = "";

if(isset($_POST['change_vat'])){
    $SQL = "UPDATE misc SET vat = ?";
    $vat = $_POST['vat'];
    $miscController->UpdateVAT($SQL, $vat);

    echo "<script>alert(\"מע''מ עודכן בהצלחה!\");</script>";
    $_SESSION['vat'] = "CEILING(unit_price+(unit_price*0.". $vat .")) AS unit_price";
    $_SESSION['vat_value_percent'] = $vat * 0.01;
    $_SESSION['vat_value'] = $vat;
}
if(isset($_POST['change_discount'])){
    $SQL = "UPDATE misc SET endOfSeasonSaleCheckbox = ?, endOfSeasonSaleDiscount = ?, categoriesSaleIds = ?, categoriesSaleDiscount = ?";

    if(isset($_POST['endOfSeasonSaleCheckbox'])){
        $miscController->UpdateSale($SQL, "ON", $_POST['endOfSeasonSaleValue'], -1, -1);
        $_SESSION['endOfSeasonSaleDiscount'] = $_POST['endOfSeasonSaleValue'];
        $_SESSION['endOfSeasonSaleCheckbox'] = true;
    }
    else if(isset($_POST['categoriesSaleCheckbox'])){
        echo "HELLO!!!!";
    }
    else{
        $miscController->UpdateSale($SQL, "OFF",-1,-1,-1);
        $_SESSION['endOfSeasonSaleDiscount'] = "";
        $_SESSION['endOfSeasonSaleCheckbox'] = false;
    }

    if($_SESSION['endOfSeasonSaleCheckbox']){

        $vat = $miscController->GetVAT();
        $_SESSION['new_price'] = "CEILING((unit_price*1.". $vat .") - (unit_price*1.". $vat ."*0." . $_SESSION['endOfSeasonSaleDiscount'] . "))";
        $_SESSION['unit_price'] = $_SESSION['new_price'] . $_SESSION['vat_alias'];
    }
    else{
        $_SESSION['unit_price'] = $_SESSION['vat_field'] . $_SESSION['vat_alias'];
    }
}


if($_SESSION['endOfSeasonSaleCheckbox']){
    $checked = "checked";
}
else{
    $checked = "";
}

$vat = $miscController->GetVAT();


PrintVatDiscountsForm($vat, $checked);

function PrintVatDiscountsForm($vat, $checked){

    echo "<div class='container'>
        <div class='col-lg-6'>
            <p class='boldText form_header'>עדכון מע''מ</p>
            <form class='form_border' action='index.php?page=vatDiscounts' method=post enctype='multipart/form-data'>
                   
                   <div class='form-group row'>
                        <label for='vat' class='input-lg align-right'>מע''מ:</label>
                        <div class='col-sm-3'>
                            <input type='number' class='form-control input-md' id='vat' name='vat' min='0' max='99' value= " . $vat . " required>   
                        </div>
                        <button type='submit' class='btn btn-primary btn-md' id='change_vat' name='change_vat'>עדכן מע''מ</button>
                   </div>
            </form>
        </div>
        <div class='col-lg-6'>
            <p class='boldText form_header'>עדכון מבצעים</p>
            <form class='form_border' action='index.php?page=vatDiscounts' method=post enctype='multipart/form-data'>
                   <div class='form-group row'>
                        
                            <div class='row-sm-3'>
                                <div class='checkbox checkbox-inline checkbox-success input-lg'>
                                    <input id=endOfSeasonSaleCheckbox name=endOfSeasonSaleCheckbox class='styled' type='checkbox' " . $checked . ">
                                    <label for=endOfSeasonSaleCheckbox>מבצע סוף עונה</label>
                                </div>
                            </div>
                            
                            <div class='row-sm-3'>
                                <label for='endOfSeasonSaleValue' class='input-lg align-right vat_discount_form endOfSeasonSaleValue'>אחוזי הנחה:</label>
                                <div class='col-sm-3'>
                                    <input type='number' class='form-control input-md vat_discount_form endOfSeasonSaleValue' name='endOfSeasonSaleValue' min='10' max='70' step='10' value='" . $_SESSION['endOfSeasonSaleDiscount'] . "' required>   
                                </div>
                                     
                            </div>
                        
                        
                   </div>
                   
                   <div class='form-group row'>
                        <div class='row-sm-3'>
                            <div class='checkbox checkbox-inline checkbox-success input-lg'>
                            <input id=categoriesSaleCheckbox name=categoriesSaleCheckbox class='styled' type='checkbox'>
                            <label for=categoriesSaleCheckbox>מבצע על קטגוריות נבחרות</label>
                            </div>
                        </div>
                   
                    </div>
            <button type='submit' class='btn btn-primary btn-md vat_discount_form' id='change_discount' name='change_discount'>שנה מבצע</button>
            </form>
        </div>
    </div>
    ";

}
?>