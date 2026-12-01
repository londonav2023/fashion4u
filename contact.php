<?php
/*
קובץ ממשק שמציג מידע על החנות
בנוסף, הקובץ מדפיס טופס צרו איתנו קשר למשתמש
*/

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include "functions.php";

$nameForContact = "";
$emailForContact = "";
$phoneForContact = "";
//לאחר לחיצה על שלח - תתבצע קריאה לפונקציה אשר שולחת מייל למנהל האתר
if(isset($_POST['contact_send'])){
    ContactMailToAdmin($_POST['contact_fullname'], $_POST['contact_email'], $_POST['contact_phone'],$_POST['contact_message']);
}
else if(isset($_SESSION['username'])){

    $nameForContact = $_SESSION['full_name'];
    $emailForContact = $_SESSION['username'];
    $phoneForContact = $_SESSION['phone'];
}
//הדפסת מידע על החנות וטופס ליצירת קשר
echo "<section>
<div class='container'>
	<!-- מי אנחנו - מידע על החנות -->
    <div class='col-lg-6'>
        <div class='row'>
          <p class='boldText form_header'>מי אנחנו?</p>
            אופנת פאר הוקמה בשנת 1982 בבית רומנו בתל אביב. <br><br>      
            החנות בלטה בנוף התל אביבי, בכך שהייתה מהראשונות להציג אופנה איכותית לגבר ממיטב המותגים מאירופה, במגע אישי וייחודי. מאז התרחבה החנות למתחם אופנה, שונה שמה ל-Fashion4U לשם מיתוג מחדש, וגדל קהל לקוחותיה בכך שכיום מציגה החנות אופנה משובחת לכל המשפחה – לגבר, לאשה, לילד או לילדה.      
        </div>   
        
		<!-- מפה המראה איפה החנות נמצאת -->
		<div class='row'>
          <iframe src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1690.6612017950167!2d34.76937875793263!3d32.06052759529858!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151d4c9c3aa7e785%3A0xf21de016405a8a79!2sDerech+Jaffa%2C+Tel+Aviv-Yafo!5e0!3m2!1sen!2sil!4v1511197482032' width='600' height='450' frameborder='0' style='border:0' allowfullscreen></iframe><br><br>
        </div>
        
		<div class='row'>
        יש לכם אירוע ואתם מחפשים מה ללבוש? הגעתם למקום הנכון!<br>      
        אצלנו באתר תמצאו את מותגי האופנה המובילים במחיר הכי זול בארץ!<br>       
        Fashion4U הינה החנות האינטרנטית הגדולה ביותר לבגדים לכל המשפחה מאזור המרכז. אצלנו באתר ניתן למצוא מגוון מוצרים של המותגים המובילים בעולם ובישראל במחירים אטרקטיביים וכן ביגוד מייבוא בלעדי, המאפשרים לחנות להציע מוצרים איכותיים במחירים נמוכים.<br>
        ניתן לבצע משלוחים ברחבי הארץ. אם לא קיבלתם את הזמנתכם במועד המבוקש, צרו אתנו קשר בטופס המצורף לדף זה או שלחו לנו מייל.      
        </div>
    </div>

    <div class='col-lg-1'></div>
    
	<!-- טופס ליצירת קשר -->
	<div class='col-lg-5'>
        <div class='row'>
        <p class='boldText form_header'>צרו איתנו קשר</p>
            <form class='form_border' action='index.php?page=contact' method=post>
                    
					<!-- שדה שם מלא - שדה טקסט -->
					<div class='form-group row'>
						<div class='col-lg-12'>
                            <label for='contact_fullname'>שם מלא</label>
                            <input type='text' class='form-control input-lg' id='contact_fullname' name='contact_fullname' value='$nameForContact' required>
                        </div>
                    </div>
                    
                        <!-- שדה שם מלא - שדה טקסט -->                  
					<div class='form-group row'>
						<div class='col-lg-12'>
                            <label for='contact_email'>כתובת E-mail</label>
                            <input type='email' class='form-control input-lg' id='contact_email' name='contact_email' value='$emailForContact' required>
                        </div>
                    </div>
                    
                                            <!-- שדה שם מלא - שדה טקסט -->                  
					<div class='form-group row'>
						<div class='col-lg-12'>
                            <label for='contact_phone'>טלפון</label>
                            <input type='number' class='form-control input-lg' id='contact_phone' name='contact_phone' value='$phoneForContact' required>
                        </div>
                    </div>
                    
					<!-- שדה גוף ההודעה - תיבת טקסט -->
                    <div class='form-group row'>
                        <div class='col-lg-12'>
                            <label for='contact_message'>גוף ההודעה</label>
                            <textarea class='form-control input-lg' rows='5' id='contact_message' name='contact_message' required></textarea>
                        </div>
                    </div>
                    <button type='submit' class='btn btn-primary btn-lg' id='contact_send' name='contact_send' onclick='contactSend()'>שלח</button>
                </form>
        </div>
    </div>
    
</div>
</section>";
?>