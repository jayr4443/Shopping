  <!-- Header END -->
  <div class="main">
      <div class="container">
          <!-- BEGIN SALE PRODUCT & NEW ARRIVALS -->
          <div class="row margin-bottom-40">
              <?php
                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                    switch ($page) {
                        case 'shop':
                            require_once 'includes/pages/v_shop.php';
                            break;
                        case 'cart':
                            require_once 'includes/pages/v_cart.php';
                            break;
                        case 'checkout':
                            require_once 'includes/pages/v_checkout.php';
                            break;
                        case 'dashboard':
                            require_once 'includes/pages/v_dashboard.php';
                            break;
                        case 'items':
                            require_once 'includes/pages/v_items.php';
                            break;
                            case 'reserved':
                                require_once 'includes/pages/v_reserved.php';
                                break;
                        default:
                            # code...
                            break;
                    }
                } ?>

          </div>
          <!-- END SALE PRODUCT & NEW ARRIVALS -->
      </div>
  </div>