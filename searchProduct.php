<!-- 'קובץ המדפיס טופס 'חיפוש מוצר לפי שם -->
<section>
        <div class="container">
			
            <div class="col-lg-8">
				<!-- POST שליחת טופס -->
				<!-- default case -->
				<!-- shop.php בדף -->
				<form action="index.php?page=shop&cat=" method=post enctype="multipart/form-data">
					<div class="form_border">
						 <div class="form-group row">
							<!-- שדה חיפוש - טקסט -->
							<div class="col-lg-6">
                                <label for="product_name" class="input-lg">הכנס שם מוצר לחיפוש</label>
                                <input type="text" class="form-control input-lg" id="product_name" name="product_name">
                            </div>
							
							<!-- כפתור חיפוש - לחיצה על הכפתור מציגה תוצאות חיפוש -->
							<div class="col-lg-2">
								<label for="search-product" class="input-lg"></label>
								<button type="submit" class="btn btn-primary btn-lg btn-block" id="search-product" name="search_product">חיפוש</button>
							</div>
						 </div>
					</div>
				</form>
			</div>
		</div>
</section>