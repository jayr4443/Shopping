<!-- BEGIN CONTENT -->
<div class="col-md-12 col-sm-12">
    <h1>Checkout</h1>
    <!-- BEGIN CHECKOUT PAGE -->
    <div class="panel-group checkout-page accordion scrollable" id="checkout-page">

        <!-- BEGIN PERSONAL INFORMATION -->
        <div id="personal-info" class="panel panel-default">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <a data-toggle="collapse" data-parent="#checkout-page" href="#personal-info-content" class="accordion-toggle">
                        Step 1: Personal Information
                    </a>
                </h2>
            </div>
            <div id="personal-info-content" class="panel-collapse collapse in">
                <div class="panel-body row">
                    <div class="col-md-12 col-sm-12">
                        <form role="form" action="#">
                            <div class="form-group">
                                <label for="full-name">Full Name</label>
                                <input type="text" id="full-name" class="form-control" placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label for="id-number">ID Number</label>
                                <input type="text" id="id-number" class="form-control" placeholder="Enter your ID number">
                            </div>
                            <div class="form-group">
                                <label for="contact-no">Contact Number</label>
                                <input type="text" id="contact-no" class="form-control" placeholder="Enter your contact number">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter your email address">
                            </div>
                            <button class="btn btn-primary" type="button" data-toggle="collapse" data-parent="#checkout-page" data-target="#payment-method-content">Continue</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        <!-- END PERSONAL INFORMATION -->

        <!-- BEGIN PAYMENT METHOD -->
        <div id="payment-method" class="panel panel-default">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <a data-toggle="collapse" data-parent="#checkout-page" href="#payment-method-content" class="accordion-toggle">
                        Step 2: Payment Method
                    </a>
                </h2>
            </div>
            <div id="payment-method-content" class="panel-collapse collapse">
                <div class="panel-body row">
                    <div class="col-md-12">
                        <p>Please select the preferred payment method to use on this order.</p>
                        <div class="radio-list">
                            <label>
                                <input type="radio" name="payment-method" value="Cash"> Cash
                            </label>
                            <label>
                                <input type="radio" name="payment-method" value="Salary Deduction"> Salary Deduction
                            </label>
                        </div>

                        <!-- Terms selection: hidden by default -->
                        <div id="terms-wrapper" class="form-group mt-3" style="display: none;">
                            <label for="payment-terms">Terms of Payment</label>
                            <select id="payment-terms" class="form-control">
                                <option value="" disabled selected>Select terms</option>
                                <option value="1">1 Term</option>
                                <option value="2">2 Terms</option>
                                <option value="3">3 Terms</option>
                            </select>
                        </div>

                        <!-- Comment box -->
                        <div class="form-group mt-3">
                            <label for="order-comment">Comment (Optional)</label>
                            <textarea id="order-comment" class="form-control" rows="3" placeholder="Add a comment about your order..."></textarea>
                        </div>

                        <button class="btn btn-primary pull-right" type="submit" data-toggle="collapse" data-parent="#checkout-page" data-target="#confirm-content">Continue</button>
                    </div>
                </div>
            </div>

        </div>
        <!-- END PAYMENT METHOD -->

        <!-- BEGIN CONFIRM ORDER -->
        <div id="confirm" class="panel panel-default">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <a data-toggle="collapse" data-parent="#checkout-page" href="#confirm-content" class="accordion-toggle">
                        Step 3: Confirm Order
                    </a>
                </h2>
            </div>
            <div id="confirm-content" class="panel-collapse collapse">
                <div class="panel-body row">
                    <div class="col-md-12 clearfix">
                        <div class="table-wrapper-responsive">
                            <table summary="Checkout cart">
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
                                <tbody id="checkout-table-body">
                                    <!-- Checkout items rendered here -->
                                </tbody>
                            </table>


                        </div>
                        <div class="checkout-total-block">
                            <ul>
                                <li class="checkout-total-price">
                                    <em>Total</em>
                                    <strong class="price" id="checkout-total-price"><span>₱</span>0.00</strong>
                                </li>
                            </ul>
                        </div>

                        <div class="clearfix"></div>
                        <button class="btn btn-primary pull-right" type="submit" id="button-confirm">Confirm Order</button>
                        <button type="button" class="btn btn-default pull-right margin-right-20">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- END CONFIRM ORDER -->

    </div>
    <!-- END CHECKOUT PAGE -->
</div>
<!-- END CONTENT -->