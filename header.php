<!DOCTYPE html>
<html dir=rtl>
<!-- קובץ ראש העמוד - ייטען בכל קישור לדף בתוך האתר -->

<head>
    <meta charset="utf-8">
    <title>Fashion4U</title>
    
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <!-- משמשים לעיצוב האתר - CSS קבצי -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="awesome-bootstrap-checkbox-master/bower_components/Font-Awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="awesome-bootstrap-checkbox-master/demo/build.css" />
    <link rel="stylesheet" href="noUiSlider.10.0.0/nouislider.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/css/bootstrap-datepicker3.css" />
    <link rel="stylesheet" href="https://formden.com/static/cdn/bootstrap-iso.css" />
	<link rel="stylesheet" href="css/shop.css">
	<!--  זה בניתי לאתר CSS קובץ -->
	<link rel="stylesheet" href="css/style.css">
    
	<!-- מפעילים שדות ובקרים שונים באתר - JS קבצי -->
	<script src="js/main/jquery-1.11.1.min.js"></script>
    <script src="js/main/bootstrap.min.js"></script>
	<script src="js/bootstrap-hover-dropdown.min.js"></script>
    <script src="js/bskit-scripts.js"></script>
    <script src="noUiSlider.10.0.0/nouislider.js"></script>
    <script src="wnumb-1.1.0/wNumb.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
	<!-- זה בניתי לאתר JS קובץ -->
	<script src="js/fash4u.js"></script>
    
</head>

<body>

        <!-- הסרגל המופיע בראש העמוד -->
        <header id="header-2">

            <nav class="main-nav navbar navbar-default navbar-fixed-top">
                <div class="container">
                    <!-- לחצן המציג את התפריט בראש העמוד - כאשר האתר מוצג בסמארטפונים ברזולוצית מסך נמוכה -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
                    </div>
					
					
					<!-- לוגו של האתר - ישתנה בהתאם לרזולוציה של המסך -->
                    <div class="navbar-header" style="height: 50px;">    
                        <img src="images/logo.jpg" class="brand-img img-responsive" id="logo" style="margin-top: 0px; margin-bottom: 0px;">
                    </div>

                    <!-- תפריט בסרגל בראש העמוד - מכיל ניווט לדפים השונים באתר -->
                    <div class="collapse navbar-collapse" id="navbar-collapse" style= "height: 50px;">
                        <ul class="nav navbar-nav navbar-right" style="margin-top: 0px;">
                            <li class="nav-item active"><a href="index.php">דף ראשי</a></li>
                            
							<!-- בחירה במגדר תציג את המוצרים של אותו מגדר -->
							<li class="nav-item"><a href="index.php?page=shop&cat=men">גברים</a></li>
                            <li class="nav-item"><a href="index.php?page=shop&cat=women">נשים</a></li>
                            <li class="nav-item"><a href="index.php?page=shop&cat=kids">ילדים</a></li>
                            <li class="nav-item dropdown">
                                <a class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="0" data-close-others="false" href="#">לפי קטגוריה<i class="fa fa-angle-down"></i></a>
                                <ul class="dropdown-menu">
								
									<!-- בחירה בקטגוריה תציג את המוצרים של אותה קטגוריה -->
                                    <li><a href="index.php?page=shop&cat=shirts">חולצות</a></li>
                                    <li><a href="index.php?page=shop&cat=shorts">מכנסיים</a></li>
                                    <li><a href="index.php?page=shop&cat=swimsuits">בגדי ים</a></li>
                                </ul>
                            </li>
							
							<!-- אפשרות יצירת קשר זמינה לכל המשתמשים -->
							<li class="nav-item"><a href="index.php?page=contact">צרו איתנו קשר</a></li>
							<?php 
							//התפריט בסרגל בראש העמוד ישנה את האפשרויות בהתאם למי שהתחבר לאתר
							if (isset($_SESSION['username'])) {
								//אם משתמש מנהל התחבר לאתר, יוצגו כל האפשרויות של החנות
								//,הכוללות הוספה/עדכון/מחיקה של מוצרים, עדכון כמויות של מוצר מסויים, הצגת הזמנות של כל המשתמשים באתר
								//וכמובן האפשרויות של משתמש רגיל (לקוח)
								if ($_SESSION['username'] == 'f4u.owner@gmail.com') {
									
									echo "
									<li class='nav-item dropdown'>
										<a class='dropdown-toggle' data-toggle='dropdown' data-hover='dropdown' data-delay='0' data-close-others='false' href='#'>אפשרויות מנהל<i class='fa fa-angle-down'></i></a>
										<ul class='dropdown-menu'>
											<li><a href='index.php?page=addProduct'>הוסף מוצר לחנות</a></li>
											<li><a href='index.php?page=searchProduct'>עדכן/מחק מוצר</a></li>
											<li><a href='index.php?page=vatDiscounts'>עדכן מע''מ ומבצעים</a></li>
											<li><a href='index.php?page=ordersListAdmin'>הצג הזמנות פעילות</a></li>
											<li><a href='index.php?page=reports'>הצג דו''חות</a></li>
											
										</ul>
									</li>";
									
									echo "
									<li class='nav-item dropdown'>
										<a class='dropdown-toggle' data-toggle='dropdown' data-hover='dropdown' data-delay='0' data-close-others='false' href='#'>החשבון שלי<i class='fa fa-angle-down'></i></a>
										<ul class='dropdown-menu'>
											<li><a href='index.php?page=updateDetails'>עדכן פרטים אישיים</a></li>
											<li><a href='index.php?page=changePassword'>החלף סיסמא</a></li>";
											//<li><a href='index.php?page=ordersList'>הצג הזמנות קודמות</a></li>
											
										echo "</ul>
									</li>";
									
									//echo "<li class='nav-item'><a href='index.php?page=showCart'>הצג סל קניות</a></li>";
									echo "<li class='nav-item'><a href='index.php?page=logout'>התנתק</a></li>";
								}
								//,אחרת (משתמש רגיל התחבר לאתר), תוצג רק האפשרות לצפות במוצרים
								//להוסיף מוצרים לסל, לבצע הזמנות, ולעדכן פרטים אישיים של חשבון המשתמש
								else if($_SESSION['username'] != "") {
									echo "
									<li class='nav-item dropdown'>
										<a class='dropdown-toggle' data-toggle='dropdown' data-hover='dropdown' data-delay='0' data-close-others='false' href='#'>החשבון שלי<i class='fa fa-angle-down'></i></a>
										<ul class='dropdown-menu'>
											<li><a href='index.php?page=updateDetails'>עדכון פרטים אישיים</a></li>
											<li><a href='index.php?page=changePassword'>החלף סיסמא</a></li>
											<li><a href='index.php?page=ordersList'>הצג הזמנות קודמות</a></li>	
										</ul>
									</li>";
									echo "<li class='nav-item'><a href='index.php?page=showCart'>הצג סל קניות</a></li>";
									echo "<li class='nav-item'><a href='index.php?page=logout'>התנתק</a></li>";
								}
							}
							//,אחרת (משתמש לא רשום), תוצג אפשרות לא פעילה של הצג סל קניות
							//ואפשרות של הרשמה והתחברות לאתר
							else{
								echo "<li class='nav-item' id='unsigned_user_cart'><a href='#'>הצג סל קניות</a></li>";
								echo "<li class='nav-item'><a href='#openModal'>הרשמה וכניסה לאתר</a></li>";
								}
							?>
                            
                        </ul>
                    </div>
                    
                </div>
                
            </nav>

        </header>







        <section>
            <!-- חלון צף עם הרשמה והתחברות לאתר -->
            <div id="openModal" class="modalDialog">
                <div class="container">

					<!-- טופס הרשמה -->
                    <div class="col-md-6">
                        <a href="#close" title="Close" class="close">X</a>
                        <p class="boldText form_header">הרשמה ללקוחות חדשים</p>
                        <form class="form_border" action="index.php?page=signup" method=post>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="firstname">שם פרטי</label>


                                    <input type="text" class="form-control input-sm" id="first_name" name="first_name" required>
                                </div>

                                <div class="col-sm-6">
                                    <label for="lastname">שם משפחה</label>
                                    <input type="text" class="form-control input-sm" id="last_name" name="last_name" required>
                                </div>
                            </div>

                            <div class="form-group row">

                                <div class="col-sm-12">
                                    <label for="email">כתובת E-Mail</label>
                                    <input type="email" class="form-control input-sm" id="email" name="email" required>
                                </div>

                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="id">סיסמא</label>
                                    <input type="password" class="form-control input-sm" id="password" name="password" required>
                                </div>

                                <div class="col-sm-6">
                                    <label for="password-verify">אימות סיסמא</label>
                                    <input type="password" class="form-control input-sm" id="password-verify" name="password-verify" required>
                                </div>
                            </div>

                            <div class="form-group row">

                                <div class="col-sm-12">
                                    <label for="address">כתובת</label>
                                    <input type="text" class="form-control input-sm" id="address" name="address" required>
                                </div>

                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="city">עיר</label>
                                    <input type="text" class="form-control input-sm" id="city" name="city" required>
                                </div>

                                <div class="col-sm-6">
                                    <label for="phone">טלפון</label>
                                    <input type="number" class="form-control input-sm" id="phone" name="phone" required>
                                </div>
                            </div>

                            <br />
                            <button type="submit" class="btn btn-primary btn-lg btn-block" id="signup" name="signup">צור חשבון</button>
                        </form>
                    </div>
                    <!-- טופס התחברות לאתר-->
					<div class="col-md-6">
                        <p class="boldText form_header">התחברות לאתר</p>
                        <form class="form_border" action="index.php?page=login" method=post>
                            <div class="form-group row-sm">
                                <label for="email_signin">כתובת E-mail</label>
                                <input type="email" class="form-control" id="email_signin" name="email_signin" placeholder="הכנס כתובת E-Mail" required>
                            </div>

                            <div class="form-group row-sm">
                                <label for="password_signin">סיסמא</label>
                                <input type="password" class="form-control" id="password_signin" name="password_signin" placeholder="הכנס סיסמא" required>
                            </div>

                            
                            <br />
                            <div class="form-group row">
                                <div class="col-sm-6">
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group row-sm">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="login" name="login">התחבר</button>

                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>	