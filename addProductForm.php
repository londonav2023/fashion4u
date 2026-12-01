<?php 
//'קובץ המדפיס טופס 'הוספת מוצר חדש

//הקובץ משתמש בקובץ ספרייה המכיל את כל הפונקציות של הממשק
include 'functions.php';
?>
    <section>
        <div class="container">
            <div class="col-lg-10">
                <p class="boldText form_header">הוספת מוצר חדש</p>
                <form action="index.php?page=addProduct" method=post enctype="multipart/form-data">
                    <div class="form_border">

                        <div class="form-group row">
                            <div class="col-lg-6">
								
								<!-- שדה שם המוצר - טקסט -->
                                <label for="productname" class="input-lg">שם המוצר</label>
                                <input type="text" class="form-control input-lg" id="product_name" name="product_name" required>
                            </div>

                            <div class="col-lg-3">
							
								<!-- שדה מחיר ליחידה - מספר -->
                                <label for="unitprice" class="input-lg">מחיר ליחידה</label> ₪
                                <input type="number" class="form-control input-lg" id="unit_price" name="unit_price" min="1" value="20" required>
                            </div>

                            <div class="col-lg-3">
							
								<!-- שדה כמות - מספר -->
                                <label for="amount" class="input-lg">כמות:</label>
                                <input type="number" class="form-control input-lg" id="unit_in_stock" name="unit_in_stock" min="0" value="0" required>
                            </div>

                        </div>

                        <div class="form-group row">
                            <div class="col-lg-6">
								
								<!-- שדה מגדר - תיבות סימון, בחירה מרובה -->
                                <label for="group" class="input-lg">מגדר</label><br>
								
								<!-- שימוש בפונקציה שמשרשרת את כל המגדרים מתוך הטבלה -->
								<!--  בבסיס הנתונים groups -->
                                <?=GroupOptions($_SESSION['groups'])?>
                            </div>



                            <div class="col-lg-6">
							
								<!-- שדה קטגוריה - בחירה מתוך רשימה -->
                                <label for="category" class="input-lg">קטגוריה</label>
                                <select class="form-control input-lg" id="category" name="category">
								
								<!-- שימוש בפונקציה שמשרשרת את כל הקטגוריות הקיימות מתוך הטבלה -->
								<!--  בבסיס הנתונים categories -->
								<?=CategoryOptions($_SESSION['categories'])?>
								</select>
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-lg-12">
							
								<!-- שדה תיאור המוצר - תיבת טקסט -->
                                <label for="description" class="input-lg">תיאור המוצר</label>
                                <textarea class="form-control input-lg" rows="3" id="description" name="description" required></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-12">
								<!-- שדה מידה - תיבות סימון, בחירה מרובה -->
                                <label for="size" class="input-lg">מידה</label><br>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-14">
                                <?=SizeOptions($_SESSION['sizes'],30,count($_SESSION['sizes'])-1)?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-14">

								<!-- שימוש בפונקציה שמשרשרת את כל המידות הקיימות מתוך הטבלה -->
								<!--  בבסיס הנתונים sizes -->
								<!-- כדי לסדר את תיבות הסימון בצורה יפה, השתמשתי בפונקציה 3 פעמים, כאשר הפרמטרים הם אינדקס התחלה ואינדקס סיום מתוך המערך-->
								<!-- (יחד עם פרמטר של המערך המכיל את כל המידות הקיימות) -->
								
                                <?=SizeOptions($_SESSION['sizes'],0,5)?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-14">
                                <?=SizeOptions($_SESSION['sizes'],6,17)?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-14">
                                <?=SizeOptions($_SESSION['sizes'],18,29)?>
                            </div>
                        </div>


                        <div class="form-group row">
                            <div class="col-lg-12">
								<!-- שדה צבע - תיבות סימון, בחירה מרובה -->
                                <label for="color" class="input-lg">צבע</label><br>
                            </div>
                            <div class="col-lg-14">
								
								<!-- שימוש בפונקציה שמשרשרת את כל הצבעים הקיימים מתוך הטבלה -->
								<!--  בבסיס הנתונים colors -->
                                <?=ColorOptions($_SESSION['colors'])?>
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-lg-12">
								<!-- שדה תמונה - בחירת קובץ מתוך המחשב -->
                                <label for="image" class="input-lg">תמונה</label>
                                <input type="file" name="image" accept="image/jpeg" id="image" required>
                            </div>

                        </div>
                        <br />
						
						<!-- כפתור הוסף מוצר - הוספת מוצר שהצליחה מקפיצה הודעה למשתמש -->
                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="add-product" name="add_product" onClick = 'AddProduct()'>הוסף מוצר</button>
                    </div>
                </form>
            </div>
        </div>
		<br />
    </section>