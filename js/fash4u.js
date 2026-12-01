'use strict';
/*
קובץ תסריט עבור אירועים באתר
הקובץ מכיל פונקציות שונות שמתרחשות בכמה מקומות באתר
*/

//region דף מוכן
$(document).ready(function() {

    //region דף חנות
    if($('.shopNav').is(':visible')){
        var shopSlider = document.getElementById('slider'); //הגדרת משתנה לסליידר

        //כאשר הדף של החנות מוצג למשתמש, תתבצע יצירת סליידר שמאפשר לקבוע טווח מחירים בסרגל פילטרים בדף של החנות
        //,סליידר מציג טווח התחלתי בין 100 ל-500 שקלים
        //,תתבצע קפיצה של 10 שקלים בהזזת אחד המתגים
        //,טווח מחירים מקסימלי נע בין 0 ל-1000 שקלים
        // המחירים המוצגים בסליידר מכילים את סימן השקל החדש
        noUiSlider.create(shopSlider, {
            start: [100, 500],
            step: 10,
            connect: true,
            range: {
                'min': 0,
                'max': 1000
            },
            format: wNumb({
                postfix: ' ₪'
            })
        });

        //הגדרת שני משתנים - מינימום ומקסימום, המקבלים נתונים מהסליידר
        var shop_limitFieldMin = document.getElementById('slider-limit-value-min');
        var shop_limitFieldMax = document.getElementById('slider-limit-value-max');

        //הפעלת אירוע שיקלוט מינימום ומקסימום מהמתגים של הסליידר וישמור אותם בשני המשתנים שהוגדרו לעיל
        shopSlider.noUiSlider.on('update', function( values, handle ){
            (handle ? shop_limitFieldMax : shop_limitFieldMin).innerHTML = values[handle];
        });

        //הפעלת אירוע שיעתיק את הערך המספרי המינימלי לתוך מזהה מינימום בדף החנות
        $('#slider-limit-value-min').on('DOMSubtreeModified',function(){
            var min_max = shopSlider.noUiSlider.get(); //הגדרת מערך שיכיל מינימום ומקסימום
            min_max[0] = parseInt(min_max[0]); //המרת האיבר המינימלי לערך מספרי
            $('#price_shop_min').val(min_max[0]); //מזהה מינימום בדף החנות מקבל ערך מספרי
        })

        //הפעלת אירוע שיעתיק את הערך המספרי המקסימלי לתוך מזהה מקסימום בדף החנות
        $('#slider-limit-value-max').on('DOMSubtreeModified',function(){
            var min_max = shopSlider.noUiSlider.get(); //הגדרת מערך שיכיל מינימום ומקסימום
            min_max[1] = parseInt(min_max[1]); //המרת האיבר המקסימלי לערך מספרי
            $('#price_shop_max').val(min_max[1]); //מזהה מקסימום בדף החנות מקבל ערך מספרי
        })
    }
    //endregion

    //region דף דו"חות
    if($('.reportsForm').is(':visible')) {
        /*
        var start_date_input=$('input[name="start_date"]'); //our date input has the name "date"
        var start_date_container=$('.bootstrap-iso form').length>0 ? $('.bootstrap-iso form').parent() : "body";
        start_date_input.datepicker({
            format: 'dd/mm/yyyy',
            container: start_date_container,
            todayHighlight: true,
            autoclose: true,
            rtl: true
        })

        var end_date_input=$('input[name="end_date"]'); //our date input has the name "date"
        var end_date_container=$('.bootstrap-iso form').length>0 ? $('.bootstrap-iso form').parent() : "body";
        end_date_input.datepicker({
            format: 'dd/mm/yyyy',
            container: end_date_container,
            todayHighlight: true,
            autoclose: true,
            rtl: true
        })
*/

        var reportSlider = document.getElementById('priceRangesSlider'); //הגדרת משתנה לסליידר

        //כאשר הדף של החנות מוצג למשתמש, תתבצע יצירת סליידר שמאפשר לקבוע טווח מחירים בסרגל פילטרים בדף של החנות
        //,סליידר מציג טווח התחלתי בין 100 ל-500 שקלים
        //,תתבצע קפיצה של 10 שקלים בהזזת אחד המתגים
        //,טווח מחירים מקסימלי נע בין 0 ל-1000 שקלים
        // המחירים המוצגים בסליידר מכילים את סימן השקל החדש
        noUiSlider.create(reportSlider, {
            start: [100, 500],
            step: 10,
            connect: true,
            range: {
                'min': 0,
                'max': 1000
            },
            format: wNumb({
                postfix: ' ₪',
            })
        });

        //הגדרת שני משתנים - מינימום ומקסימום, המקבלים נתונים מהסליידר
        var limitFieldMin = document.getElementById('slider-limit-value-min');
        var limitFieldMax = document.getElementById('slider-limit-value-max');

        //הפעלת אירוע שיקלוט מינימום ומקסימום מהמתגים של הסליידר וישמור אותם בשני המשתנים שהוגדרו לעיל
        reportSlider.noUiSlider.on('update', function( values, handle ){
            (handle ? limitFieldMax : limitFieldMin).innerHTML = values[handle];
        });

        //הפעלת אירוע שיעתיק את הערך המספרי המינימלי לתוך מזהה מינימום בדף החנות
        $('#slider-limit-value-min').on('DOMSubtreeModified',function(){
            var min_max = reportSlider.noUiSlider.get(); //הגדרת מערך שיכיל מינימום ומקסימום
            min_max[0] = parseInt(min_max[0]); //המרת האיבר המינימלי לערך מספרי
            $('#price_shop_min').val(min_max[0]); //מזהה מינימום בדף החנות מקבל ערך מספרי
        })

        //הפעלת אירוע שיעתיק את הערך המספרי המקסימלי לתוך מזהה מקסימום בדף החנות
        $('#slider-limit-value-max').on('DOMSubtreeModified',function(){
            var min_max = reportSlider.noUiSlider.get(); //הגדרת מערך שיכיל מינימום ומקסימום
            min_max[1] = parseInt(min_max[1]); //המרת האיבר המקסימלי לערך מספרי
            $('#price_shop_max').val(min_max[1]); //מזהה מקסימום בדף החנות מקבל ערך מספרי
        })
    }


    $(".reportsForm").hide();

    $("#report_type").change(function () {
		if($("#report_type").val() == 'מלאי'){
            $(".reportsForm").hide();
		    $("#stockContainer").show();
            $("#stockContainer_moreOptions").show();
            $("#buttonPrint").show();
		}
		else {
            $(".reportsForm").hide();
			$("#ordersOptionsContainer").show();
            $("#ordersMoreOptionsContainer").show();
            $('#priceRange').prop('checked', false);

        }
    });

    $('#byCustomer').click(function () {
        if ($(this).is(':checked')) {
            $("#ordersCustomerContainer").show();
            $("#ordersStatusContainer").hide();
            $("#buttonPrint").show();
        }
    });

    $('#byStatus').click(function () {
        if ($(this).is(':checked')) {
            $("#ordersCustomerContainer").hide();
            $("#ordersStatusContainer").show();
            $("#buttonPrint").show();
        }
    });

    $('#rangeDates').click(function () {
        if ($(this).is(':checked')) {
            $("#start_date").show();
            $("#end_date").show();
        }
        else{
            $("#start_date").hide();
            $("#end_date").hide();
        }
    });


    $('#priceRange').click(function () {
        if ($(this).is(':checked')) {
            $("#stockContainer_priceRange").show();
            $("#mostSold").attr("disabled", true);
            $("#outOfStock").attr("disabled", true);
            changeColor('mostSoldLabel' , '#ededed');
            changeColor('outOfStockLabel' , '#ededed');
        }
        else{
            $("#stockContainer_priceRange").hide();
            $("#mostSold").removeAttr("disabled");
            $("#outOfStock").removeAttr("disabled");
            changeColor('mostSoldLabel' , 'black');
            changeColor('outOfStockLabel' , 'black');
        }
    });
    //endregion

    //region דף עדכן מע''מ ומבצעים

    if($('.vat_discount_form').is(':visible')) {
        $(".vat_discount_form").hide();

        $("#endOfSeasonSaleCheckbox").on('click', function () {
            endOfSeasonSaleCheckbox();

        });

        $("#categoriesSaleCheckbox").on('click', function () {
            categoriesSaleCheckbox();

        });

        endOfSeasonSaleCheckbox();
        categoriesSaleCheckbox();
        activateChangeDiscount();
    }


    //endregion

    //region הודעות שגיאה
    //הודעת שגיאה עבור משתמש לא רשום המנסה להכנס לדף של סל הקניות
	$('#unsigned_user_cart').click(function(){
		alert("התחבר למערכת בשביל להציג את סל הקניות");
	});
	
	//הודעת שגיאה עבור משתמש לא רשום שרוצה להוסיף מוצר לסל
	$('#not_logged_in').click(function(){
		alert("על מנת להוסיף מוצרים לסל, עליך להיות מחובר/ת למערכת!");
	});
    //endregion

    //region דף הצג מוצר

    //region פונקציות לשדות 'צבע' ו-'כמות' בטופס הצג מוצר

    /* 1 */
    //פונקציה אשר מעדכנת שדה 'צבע' בדף הצג מוצר
	function UpdateColorField(){
		$('#color').remove(); //מחיקת שדה ישן של צבע

		var colorField = 1; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת בשרת
		var size = $("#size").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
		var selected = "";

		//שליחת נתונים לשרת - משתנה עזר ומשתנה מידה
		//לאחר ביצוע הפעולות בשרת, הפעולות הבאות מתבצעות בבלוק זה
		$.post('ajax.php',{'colorField':colorField, 'size':size},function(data){

			var colorsList = data.split(" "); //פירוק מחרוזת שהוחזרה מהשרת ושמירתה במערך מקומי

			var $container = $('#colorContainer'); //הגדרת קונטיינר חדש - השדה החדש של צבע יתווסף לקונטיינר

			//select הגדרת תגית
			//תכיל רשימה של צבעים קיימים עבור המידה שנבחרה HTML תגית זו של
			var startSelect = "<select class='form-control input-sm' id='color'> ";
			var endSelect = "</select>";

			var optionsSelect = ""; //הגדרת מחרוזת עבור רשימה של צבעים - אפשרויות לבחירה מתוך שדה צבע

			//לולאה שמשרשרת כל פעם צבע אחר לתוך מחרוזת עבור רשימה של צבעים לבחירה
			for(var i = 0; i < colorsList.length; i++){
				optionsSelect += "<option>" + colorsList[i] + "</option>\n";
			}

			//הגדרת משתנה חדש של אלמנט - משתנה זה ישמש עבור שדה צבע חדש לחלוטין במקום הקודם שנמחק
			var $newEl = $(startSelect + optionsSelect + endSelect);
			selected = colorsList[0];

			//הוספת שדה חדש של צבע לתוך הקונטיינר
			$container.append($newEl);
			$newEl.appendTo($container);

			//ביצוע פונקציה אשר תחליף שדה ישן של כמות בשדה חדש
			UpdateAmountInProduct();

			//הפעלת אירוע שיפעיל פונקציה להחלפת שדה של כמות
			//האירוע יתרחש בכל פעם שהמשתמש בוחר בצבע אחר בטופס
			$("#color").on('change', UpdateAmountInProduct);
		})

	} //סוף פונקציה

    /* 2 */
	//פונקציה אשר מעדכנת שדה 'כמות' בדף הצג מוצר
	function UpdateAmountInProduct(){
		$('#amount').remove(); //מחיקת שדה ישן של כמות
		var amountField = 1; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
		var size = $("#size").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
		var color = $("#color").val(); //משתנה מקבל ערך מתוך השדה צבע בטופס

		//שליחת נתונים לשרת - משתנה עזר, משתנה מידה, ומשתנה צבע
		//לאחר ביצוע הפעולות בשרת, הפעולות הבאות מתבצעות בבלוק זה
		$.post('ajax.php',{'amountField':amountField, 'size':size, 'color':color},function(data){

			var $container = $('#amountContainer'); //הגדרת קונטיינר חדש - השדה החדש של כמות יתווסף לקונטיינר

			//הגדרת משתנה חדש של אלמנט - משתנה זה ישמש עבור שדה כמות חדש לחלוטין במקום הקודם שנמחק
			var $newEl = $("<input type='number' class='form-control input-sm' id='amount' min='1' max=" + parseInt(data) + " value='1'>"); //בניית שדה חדש

			//הוספת שדה חדש של כמות לתוך הקונטיינר
			$container.append($newEl);
			$newEl.appendTo($container);

		})

	} //סוף פונקציה
    //endregion

    //region שינוי שדות בהצג המוצר
    if($('#showProduct_page').is(':visible')) {
        //:כאשר הטופס של הצג מוצר מוצג למשתמש - יבוצעו שתי השורות הבאות
        //ביצוע פונקציה אשר תחליף שדה ישן של כמות בשדה חדש
        UpdateColorField();

        //הפעלת אירוע שיפעיל פונקציה להחלפת שדה של צבע
        //האירוע יתרחש בכל פעם שהמשתמש בוחר במידה אחרת בטופס
        $('#size').on('change', UpdateColorField);

    }
    //endregion

    //endregion

    //region דף עדכן כמות

    function UpdateAmountFieldInUpdateAmount(){
        $('#amount_update').remove(); //מחיקת שדה ישן של כמות
        $('#currentAmountText').remove(); //מחיקת טקסט המציין את הכמות הנוכחית למידה וצבע

        var amountField_updateAmount = 1; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
        var size_updateAmount = $("#size_update").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
        var color_updateAmount = $("#color_update").val(); //משתנה מקבל ערך מתוך השדה צבע בטופס

        $.post('ajax.php',{'amountField_updateAmount':amountField_updateAmount, 'size':size_updateAmount, 'color':color_updateAmount},function(data){

            var $container = $('#amountContainer_updateAmount'); //הגדרת קונטיינר חדש - השדה החדש של כמות יתווסף לקונטיינר

            //הגדרת משתנה חדש של אלמנט - משתנה זה ישמש עבור שדה כמות חדש לחלוטין במקום הקודם שנמחק
            var $newEl = $("<input type='number' class='form-control input-sm align-left' id='amount_update' min=" + parseInt(data) + " max='100' value='1' onchange='return check_value();'>"); //בניית שדה חדש

            //הוספת שדה חדש של כמות לתוך הקונטיינר
            $container.append($newEl);
            $newEl.appendTo($container);


            var currentAmount = parseInt(data) * -1;
            $container = $('#showCurrentAmountContainer'); //הגדרת קונטיינר חדש - השדה החדש של כמות יתווסף לקונטיינר
            $newEl = $("<p id='currentAmountText' class='boldText'> כמות נוכחית עבור מידה וצבע: " + currentAmount + "</p>"); //בניית שדה חדש

            //הוספת שדה חדש של כמות לתוך הקונטיינר
            $container.append($newEl);
            $newEl.appendTo($container);

        })
    }

    if($('#updateAmount_page').is(':visible')) {

        //כאשר הטופס של 'עדכן כמות' מוצג למנהל האתר - יבוצעו 3 השורות הבאות:
        //ביצוע פונקציה אשר תחליף שדה ישן של כמות בשדה חדש
        UpdateAmountFieldInUpdateAmount();

        //הפעלת אירועים שיפעילו פונקציה להחלפת שדה של כמות
        $("#size_update").on('change', UpdateAmountFieldInUpdateAmount);
        $("#color_update").on('change', UpdateAmountFieldInUpdateAmount);
    }
    //endregion

});
//endregion

//region הודעות אישור
//הודעת אישור לאחר הוספת מוצר ע"י מנהל האתר
function AddProduct()
{
	alert("המוצר נוסף בהצלחה!");
}

//הודעת אישור לאחר עדכון מוצר ע"י מנהל האתר
function UpdateProduct()
{
	alert("המוצר עודכן בהצלחה!");
}

//הודעה לפני מחיקת מוצר ע"י מנהל האתר
function ShowConfirm(id)
{
	
    // בניית ההודעה
	//הודעה לפני מחיקת מוצר
    var c = confirm("האם למחוק מוצר זה?");
    
    //לאחר לחיצה על כן - המוצר יימחק מהחנות
    if(c) {
		alert("המוצר נמחק בהצלחה!");
        window.location = "index.php?page=deleteProduct&product=" + id;
		}
}

//הודעת אישור לאחר ביצוע הזמנה ע"י הלקוח או מנהל האתר
function PlaceOrder()
{
	alert("ההזמנה בוצעה בהצלחה!\nחשבונית תישלח לכתובת האימייל שלך");
}

//הודעת אישור לאחר שליחת מילוי טופס יצירת קשר ע"י המשתמש
function ContactSend(){
    alert("ההודעה נשלחה בהצלחה!\nאנו נחזור אליך בהקדם");
}
//endregion

//region סל הקניות

/* 1 */
//פונקציה שמוסיפה מוצר לסל
function AddToCart()
{
	var action = 'add'; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
	var color = $("#color").val(); //משתנה מקבל ערך מתוך השדה צבע בטופס
	var size = $("#size").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
	var amount = $("#amount").val(); //משתנה מקבל ערך מתוך השדה כמות בטופס
	
	//שליחת נתונים לשרת - משתנה עזר, משתנה צבע, משתנה מידה, ומשתנה כמות
	//לאחר ביצוע הפעולות בשרת, הפעולות הבאות מתבצעות בבלוק זה
	$.post('ajax.php',{'action':action, 'color':color,'size':size,'amount':amount},function(data){
		alert(data); //הדפסת הודעה מתאימה למשתמש
		location.reload(); //רענון הדף
	})
}

/* 2 */
//פונקציה שמסירה מוצר מהסל
function DeleteFromCart(customer_id, product_id,size, color, amount)
{
	var action = 'remove'; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
	
	//שליחת נתונים לשרת - משתנה עזר, מספר לקוח, מק"ט של מוצר, מידה, צבע, וכמות
	//לאחר ביצוע הפעולות בשרת, הפעולות הבאות מתבצעות בבלוק זה
	$.post('ajax.php',{'action':action, 'customer_id':customer_id, 'product_id':product_id, 'size':size, 'color':color, 'amount':amount},function(data){
		alert(data); //הדפסת הודעה מתאימה למשתמש
		location.reload(); //רענון הדף
	})
	
}
//endregion

//region עדכון כמות של מוצר
//פונקציה שמעדכנת כמות של קומבינציה (מידה וצבע) של מוצר מסויים
function UpdateAmountInCombination()
{
	var newAmount = 1; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
    var color = $("#color_update").val(); //משתנה מקבל ערך מתוך השדה צבע בטופס
    var size = $("#size_update").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
    var amount = $("#amount_update").val(); //משתנה מקבל ערך מתוך השדה כמות בטופס

	//שליחת נתונים לשרת - משתנה עזר, משתנה צבע, משתנה מידה, ומשתנה כמות
	//לאחר ביצוע הפעולות בשרת, הפעולות הבאות מתבצעות בבלוק זה
    $.post('ajax.php',{'newAmount':newAmount, 'size':size ,'color':color, 'amount':amount},function(data){
		alert(data); //הדפסת הודעה מתאימה למשתמש
    }).done(function(){
        $('#amount_update').remove(); //מחיקת שדה ישן של כמות
        $('#currentAmountText').remove(); //מחיקת טקסט המציין את הכמות הנוכחית למידה וצבע

        var amountField_updateAmount = 1; //הגדרת משתנה עזר שיאפשר למערכת להיכנס לבלוק של קוד המתאים בשרת
        var size_updateAmount = $("#size_update").val(); //משתנה מקבל ערך מתוך השדה מידה בטופס
        var color_updateAmount = $("#color_update").val(); //משתנה מקבל ערך מתוך השדה צבע בטופס

        $.post('ajax.php',{'amountField_updateAmount':amountField_updateAmount, 'size':size_updateAmount, 'color':color_updateAmount},function(data){

            var $container = $('#amountContainer_updateAmount'); //הגדרת קונטיינר חדש - השדה החדש של כמות יתווסף לקונטיינר

            //הגדרת משתנה חדש של אלמנט - משתנה זה ישמש עבור שדה כמות חדש לחלוטין במקום הקודם שנמחק
            var $newEl = $("<input type='number' class='form-control input-sm align-left' id='amount_update' min=" + parseInt(data) + " max='100' value='1' onchange='return check_value();'>"); //בניית שדה חדש

            //הוספת שדה חדש של כמות לתוך הקונטיינר
            $container.append($newEl);
            $newEl.appendTo($container);


            var currentAmount = parseInt(data) * -1;
            $container = $('#showCurrentAmountContainer'); //הגדרת קונטיינר חדש - השדה החדש של כמות יתווסף לקונטיינר
            $newEl = $("<p id='currentAmountText' class='boldText'> כמות נוכחית עבור מידה וצבע: " + currentAmount + "</p>"); //בניית שדה חדש

            //הוספת שדה חדש של כמות לתוך הקונטיינר
            $container.append($newEl);
            $newEl.appendTo($container);
        })
    });


}
//endregion

//region פונקציות נוספות
//פונקציה שמבצעת מעבר לדף הקודם באתר
function GoBack(){
    window.history.back();
}

//פונקציה שמסתירה את הלחצנים בדו"ח לאחר לחיצה על 'הדפס דו"ח'
function removeButtons(){
    $("#noprint").hide();
}

//פונקציה שמשנה את הצבע של הטקסט המופיע בתיבות הסימון של הטופס של בניית דו"ח
function changeColor(id, newColor) {
    $("#" + id).css("color", newColor);
}

function check_value(){
    //get the number
    var number = $('#amount_update').val();

    if(number == 0){
            $("#amount_update").val(null);
    }
}

function endOfSeasonSaleCheckbox() {
    if ($("#endOfSeasonSaleCheckbox").is(':checked')) {
        $("#categoriesSaleCheckbox").attr("disabled", true);
        $("#change_discount").show();
        $(".endOfSeasonSaleValue").show();

    }
    else{
        $("#categoriesSaleCheckbox").removeAttr("disabled");
        //$("#change_discount").hide();
        $(".endOfSeasonSaleValue").hide();
    }
}

function categoriesSaleCheckbox() {
    if ($("#categoriesSaleCheckbox").is(':checked')) {
        $("#endOfSeasonSaleCheckbox").attr("disabled", true);
        $("#change_discount").show();
    }
    else{
        $("#endOfSeasonSaleCheckbox").removeAttr("disabled");
        //$("#change_discount").hide();
    }
}
//endregion