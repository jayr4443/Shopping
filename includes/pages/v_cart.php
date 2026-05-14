   <!-- BEGIN CONTENT -->
   <div class="col-md-12 col-sm-12">
       <h1>Shopping cart</h1>
       <div class="goods-page">
           <div class="goods-data clearfix">
               <div class="table-wrapper-responsive">
                   <table summary="Shopping cart">
                       <thead>
                           <tr>
                               <th class="goods-page-image">Image</th>
                               <th class="goods-page-description">Description</th>
                               <th class="goods-page-ref-no">Ref No</th>
                               <th class="goods-page-quantity">Quantity</th>
                               <th class="goods-page-price">Unit price</th>
                               <th class="goods-page-total" colspan="2">Total</th>
                           </tr>
                       </thead>
                       <tbody id="cart-table-body">
                           <!-- Items will be appended here dynamically -->
                       </tbody>
                   </table>

               </div>

               <div class="shopping-total">
                   <ul>
                       <!-- <li>
                           <em>Sub total</em>
                           <strong class="price"><span>$</span>47.00</strong>
                       </li> -->
                       <!-- <li>
                           <em>Shipping cost</em>
                           <strong class="price"><span>$</span>3.00</strong>
                       </li> -->
                       <li class="shopping-total-price">
                           <em>Total</em>
                           <strong class="price"><span>₱</span>0</strong>
                       </li>
                   </ul>
               </div>
           </div>
           <a href="?page=shop" class="btn btn-default">
               Continue shopping <i class="fa fa-shopping-cart"></i>
           </a>

           <a href="?page=checkout" class="btn btn-primary">
               Checkout <i class="fa fa-check"></i>
           </a>
       </div>
   </div>
   <!-- END CONTENT -->