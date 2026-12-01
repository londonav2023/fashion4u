            <section>
			
			<!-- דף הבית של האתר -->
			<div class="container">
			
                <!-- מצגת שקופיות שמחליפה שקופית כל כמה שניות -->
				<!-- משמש כשער הכניסה לאתר -->
				<div id="myCarousel" class="carousel slide" data-ride="carousel">
                    
					<!-- מנגנון החלפת שקופית -->
                    <ol class="carousel-indicators">
                        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                        <li data-target="#myCarousel" data-slide-to="1"></li>
                        <li data-target="#myCarousel" data-slide-to="2"></li>
						<li data-target="#myCarousel" data-slide-to="3"></li>
						<li data-target="#myCarousel" data-slide-to="4"></li>
                    </ol>

                    <!-- שקופיות המוצגות בדף הבית -->
                    <div class="carousel-inner">

                        <div class="item active">
                            <img src="1.jpg" style="width:100%;">
                            <h2>
                                <?php
                                if($_SESSION['endOfSeasonSaleCheckbox']){
                                    echo "מבצע סוף עונה! " . $_SESSION['endOfSeasonSaleDiscount'] . "% הנחה על כל המוצרים!!";
                                }
                                ?>
                            </h2>

                            <div class="carousel-caption">
                                <p class="boldText carousel_header">ברוכים הבאים לאתר Fashion4U!</p>

                            </div>
                        </div>

                        <div class="item">
                            <img src="2.jpg" style="width:100%;">
                            <h2>
                                <?php
                                if($_SESSION['endOfSeasonSaleCheckbox']){
                                    echo "מבצע סוף עונה! " . $_SESSION['endOfSeasonSaleDiscount'] . "% הנחה על כל המוצרים!!";
                                }
                                ?>
                            </h2>

                            <div class="carousel-caption">
                                <p class="boldText carousel_header">Fashion4U - חנות בגדים לכל המשפחה</p>

                            </div>
                        </div>

                        <div class="item">
                            <img src="3.jpg" style="width:100%;">
                            <h2>
                                <?php
                                if($_SESSION['endOfSeasonSaleCheckbox']){
                                    echo "מבצע סוף עונה! " . $_SESSION['endOfSeasonSaleDiscount'] . "% הנחה על כל המוצרים!!";
                                }
                                ?>
                            </h2>

                            <div class="carousel-caption">
                                <p class="boldText carousel_header">בגדים לכולם!</p>
                            </div>
                        </div>

                        <div class="item">
                            <img src="4.jpg" style="width:100%;">
                            <h2>
                                <?php
                                if($_SESSION['endOfSeasonSaleCheckbox']){
                                    echo "מבצע סוף עונה! " . $_SESSION['endOfSeasonSaleDiscount'] . "% הנחה על כל המוצרים!!";
                                }
                                ?>
                            </h2>

                            <div class="carousel-caption">
                                <p class="boldText carousel_header">קנייה מהנה!</p>
                            </div>
                        </div>

                        <div class="item">
                            <img src="5.jpg" style="width:100%;">
                            <h2>
                                <?php
                                if($_SESSION['endOfSeasonSaleCheckbox']){
                                    echo "מבצע סוף עונה! " . $_SESSION['endOfSeasonSaleDiscount'] . "% הנחה על כל המוצרים!!";
                                }
                                ?>
                            </h2>

                            <div class="carousel-caption">
                                <p class="boldText carousel_header">Fashion4U - החנות שלכם לכל עונה!</p>
                            </div>
                        </div>

                    </div>

                    <!-- בקרי שליטה בדפדוף בין השקופיות - ימינה ושמאלה -->
                    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                        <span class="glyphicon glyphicon-chevron-left"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="right carousel-control" href="#myCarousel" data-slide="next">
                        <span class="glyphicon glyphicon-chevron-right"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>