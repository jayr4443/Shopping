if (page == "shop") {
  console.log(" shop lang to ");
  $(document).ready(function () {
function loadProducts(searchTerm = '', page = 1, itemsPerPage = 8) {
  $.ajax({
    url: "includes/queries/q_shopItems.php",
    method: "POST",
    dataType: "json",
    data: {
      action: "get_available_items",
      search: searchTerm,
      page: page,
      limit: itemsPerPage
    },
    success: function (data) {
      let html = "";
      data.products.forEach(function (product) {
        const formattedSRP = parseFloat(product.srp).toLocaleString("en-PH", {
          style: "currency",
          currency: "PHP",
        });

        html += `
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="product-item" data-id="${product.id}">
              <div class="pi-img-wrapper">
                <img src="${product.image}" class="img-responsive" alt="${product.name}">
                <div>
                  <a href="${product.image}" class="btn btn-default fancybox-button">Zoom</a>
                  <a href="#product-pop-up" class="btn btn-default fancybox-fast-view" data-id="${product.id}">View</a>
                </div>
              </div>
              <h3><a href="shop-item.html">${product.name}</a></h3>
              <div class="pi-price">${formattedSRP}</div>
              <a href="javascript:;" class="btn btn-default add2cart">Add to cart</a>
              ${product.is_new ? '<div class="sticker sticker-new"></div>' : ''}
              ${product.is_sale ? '<div class="sticker sticker-sale"></div>' : ''}
            </div>
          </div>
        `;
      });

      $("#product-list").html(html);

      // Pagination info
      $(".items-info").text(`Items ${data.start} to ${data.end} of ${data.total} total`);

      // Simple pagination render
      let pagHTML = `<li><a href="javascript:;" class="page-link" data-page="${data.current - 1}">&laquo;</a></li>`;
      for (let i = 1; i <= data.pages; i++) {
        pagHTML += `<li ${i === data.current ? 'class="active"' : ''}><a href="javascript:;" class="page-link" data-page="${i}">${i}</a></li>`;
      }
      pagHTML += `<li><a href="javascript:;" class="page-link" data-page="${data.current + 1}">&raquo;</a></li>`;
      $(".pagination").html(pagHTML);
    },
    error: function () {
      $("#product-list").html('<div class="col-12"><p class="text-danger">Failed to load products.</p></div>');
    },
  });
}

// Event: Search
$("form").on("submit", function (e) {
  e.preventDefault();
  const term = $(this).find("input").val();
  loadProducts(term, 1); // Reset to page 1 on search
});

// Event: Pagination click
$(document).on("click", ".page-link", function () {
  const page = $(this).data("page");
  const searchTerm = $("form").find("input").val();
  if (page >= 1) loadProducts(searchTerm, page);
});

// Initial load
loadProducts();

 setInterval(function () {
  const searchTerm = $("form").find("input").val();
  const currentPage = $(".pagination li.active .page-link").data("page") || 1;
  loadProducts(searchTerm, currentPage);
}, 1000);

  });

  var LoadQuantity = false;
  var GlobalitemID = 0;
  var stockInterval = null;
  function GetItemStock() {
    if (!GlobalitemID) return;
    // console.log(GlobalitemID)
    $.ajax({
      url: "includes/queries/q_shopItems.php",
      method: "POST",
      dataType: "json",
      data: {
        action: "get_item_stock",
        item_id: GlobalitemID,
      },
      success: function (response) {
        if (response.length === 0) {
          alert("Product not found or out of stock.");
          return;
        }

        const stock = response[0];
        console.log(stock);
        const newStock = parseInt(stock.available_stock, 10);
        const currentStock = parseInt($("#available-stock").text(), 10);
        const currentQty = parseInt($("#product-quantity").val(), 10);

        // Update stock if the product's quantity is greater than the available stock
        if (currentQty > newStock) {
          $("#product-quantity").val(newStock); // Set the product quantity to available stock
        }
        if (newStock !== currentStock) {
          // Update availability text
          const availabilityText = newStock > 0 ? "In Stock" : "Out of Stock";
          $("#product-pop-up .availability strong").text(availabilityText);

          // Update available stock
          $("#available-stock").text(newStock);
          console.log(newStock);
        }
      },
      error: function () {
        console.error("Failed to fetch stock.");
      },
    });
  }

  // adding cart
  $(document).on("click", ".quantity-up", function () {
    const $input = $("#product-quantity");
    let currentQty = parseInt($input.val(), 10) || 1;
    const availableStock = parseInt($("#available-stock").text(), 10);
    const $warning = $(".stock-warning");
    const $upBtn = $(".quantity-up");

    $warning.remove(); // Remove old warning

    if (currentQty < availableStock) {
      $input.val(currentQty);
    }

    // Disable if reached limit
    if (currentQty >= availableStock) {
      $upBtn.prop("disabled", true);
    }
  });

  $(document).on("click", ".quantity-down", function () {
    const $input = $("#product-quantity");
    let currentQty = parseInt($input.val(), 10) || 1;
    const availableStock = parseInt($("#available-stock").text(), 10);
    const $upBtn = $(".quantity-up");

    $(".stock-warning").remove(); // Remove old warning

    if (currentQty > 1) {
      $input.val(currentQty);
    }

    // Re-enable increment if previously disabled
    if (currentQty < availableStock) {
      $upBtn.prop("disabled", false);
    }
  });

  $(document).on("click", ".fancybox-fast-view", function (e) {
    const itemId = $(this).data("id");
    GlobalitemID = itemId;
    LoadQuantity = true;

    if (!window.stockInterval) {
      window.stockInterval = setInterval(() => {
        if (LoadQuantity) {
          GetItemStock();
        }
      }, 500);
    }

    $.ajax({
      url: "includes/queries/q_shopItems.php",
      method: "POST",
      dataType: "json",
      data: {
        action: "get_item_details",
        item_id: itemId,
      },
      success: function (products) {
        if (products.length === 0) {
          alert("Product not found or out of stock.");
          return;
        }

        const product = products[0];

        // Format price and srp
        const formattedSRP = parseFloat(product.srp).toLocaleString("en-PH", {
          style: "currency",
          currency: "PHP",
        });

        const formattedPrice = parseFloat(product.price).toLocaleString(
          "en-PH",
          {
            style: "currency",
            currency: "PHP",
          }
        );

        // Update product image
        $("#product-pop-up .product-main-image img")
          .attr("src", product.image)
          .attr("alt", product.name);

        // Update product name
        $("#product-pop-up h2").text(product.name);

        // Update price and SRP
        $("#product-pop-up .price strong").html(formattedSRP);
        $("#product-pop-up .price em span").text(formattedPrice);
        // Hide <em> tag if SRP and actual price are the same
        if (formattedSRP === formattedPrice) {
          $("#product-pop-up .price em").hide();
        } else {
          $("#product-pop-up .price em").show();
        }
        // Update availability
        $("#product-pop-up .availability strong").text(
          product.available_stock > 0 ? "In Stock" : "Out of Stock"
        );

        // Update available stock
        $("#product-pop-up #available-stock").text(product.available_stock);

        // Update description
        $("#product-pop-up .description p").text(product.description);

        // Show or hide "Sale" sticker
        if (product.is_sale) {
          $(".sticker-sale").show();
        } else {
          $(".sticker-sale").hide();
        }

        // Show or hide "New" sticker
        if (product.is_new) {
          $(".sticker-new").show();
        } else {
          $(".sticker-new").hide();
        }

        // Set data-id on modal for cart action
        $("#product-pop-up").attr("data-id", product.id);

        // Show the modal
        $("#product-pop-up").fadeIn();
      },
      error: function () {
        alert("Failed to load product details.");
      },
    });
  });

  $(document).on("click", ".add2cart", function (e) {
    e.preventDefault();

    const $btn = $(this);
    const $parent = $btn.closest(".product-item");
    const productId = $parent.data("id");

    const productName =
      $parent.find(".product-name").first().text().trim() ||
      $parent.find("h2").first().text().trim() ||
      $parent.find("h3 a").first().text().trim();

    const productImage = $parent.find("img").first().attr("src");
    const productPrice = parseFloat(
      $parent.find(".pi-price").text().replace("₱", "").replace(",", "")
    );
    const $cartIcon = $(".top-cart-block");

    if (!productId) {
      toastr.warning("Product ID is missing.");
      return;
    }

    $.ajax({
      url: "includes/queries/q_shopItems.php",
      method: "POST",
      data: {
        item_id: productId,
        action: "get_item_stock",
      },
      dataType: "json",
      success: function (products) {
        if (products.length === 0) {
          toastr.warning("Product not found or out of stock.");
          return;
        }

        const product = products[0];
        const availableQty = parseInt(product.available_stock);

        let cart = JSON.parse(localStorage.getItem("cartItems")) || [];
        const existingIndex = cart.findIndex((item) => item.id === productId);

        if (existingIndex > -1) {
          const currentQty = cart[existingIndex].quantity;

          if (currentQty < availableQty) {
            cart[existingIndex].quantity += 1;
            localStorage.setItem("cartItems", JSON.stringify(cart));
            renderCart();
            showSuccess(
              productName,
              productImage,
              currentQty + 1,
              availableQty,
              $btn,
              $cartIcon
            );
          } else {
            toastr.warning(
              `"${productName}" reached max stock limit of ${availableQty}.`
            );
          }
        } else {
          if (availableQty > 0) {
            cart.push({
              id: productId,
              name: productName,
              image: productImage,
              srp: productPrice,
              quantity: 1,
              availableQty: availableQty,
            });
            localStorage.setItem("cartItems", JSON.stringify(cart));
            renderCart();
            showSuccess(
              productName,
              productImage,
              1,
              availableQty,
              $btn,
              $cartIcon
            );
          } else {
            toastr.warning("This item is out of stock.");
          }
        }
      },
      error: function () {
        toastr.error("Server communication error.");
      },
    });
  });

  // ✅ Helper function for success UI
  function showSuccess(name, image, currentQty, availableQty, $btn, $cartIcon) {
    toastr.success(
      `"${name}" added to cart.<br>Quantity in cart: <strong>${currentQty}</strong><br>Available stock: <strong>${availableQty}</strong>`,
      "Added to Cart",
      {
        positionClass: "toast-bottom-center",
        progressBar: true,
        closeButton: true,
        timeOut: 5000,
        showEasing: "swing",
        hideEasing: "linear",
        showMethod: "fadeIn",
        hideMethod: "fadeOut",
        // allowHtml: true,
      }
    );

    if (image) {
      $("<img />", { src: image })
        .css({
          opacity: 0.7,
          position: "absolute",
          height: "150px",
          width: "150px",
          zIndex: 1000,
          borderRadius: "10px",
          top: $btn.offset().top,
          left: $btn.offset().left,
        })
        .appendTo("body")
        .animate(
          {
            top: $cartIcon.offset().top + 10,
            left: $cartIcon.offset().left + 10,
            width: 50,
            height: 50,
          },
          1000,
          "easeInOutExpo",
          function () {
            $(this).remove();
            $cartIcon.addClass("shake-cart");
            setTimeout(() => $cartIcon.removeClass("shake-cart"), 500);
          }
        );
    }
  }

  renderCart();
  function renderCart() {
    const cart = JSON.parse(localStorage.getItem("cartItems")) || [];

    const $scroller = $(".top-cart-content .scroller");
    const $count = $(".top-cart-info-count");
    const $value = $(".top-cart-info-value");
    const $cartBlock = $(".top-cart-block");

    $scroller.empty();

    if (cart.length === 0) {
      $cartBlock.hide();
      $('a[href="?page=shop"]').closest("li").hide();
    } else {
      $cartBlock.show();

      let totalPrice = 0;

      cart.forEach((item, index) => {
        const quantity = parseInt(item.quantity) || 0;
        const srp = parseFloat(item.srp) || 0;
        const itemTotal = srp * quantity;
        totalPrice += itemTotal;

        const formattedSRP = srp.toLocaleString("en-PH", {
          style: "currency",
          currency: "PHP",
        });
        const formattedItemTotal = itemTotal.toLocaleString("en-PH", {
          style: "currency",
          currency: "PHP",
        });

        const li = `
        <li data-index="${index}" style="margin-bottom: 10px;">
          <a href="#" title="${item.name}">
            <img src="${item.image}" alt="${item.name}" width="37" height="34" style="border-radius: 4px;">
          </a>
          <div style="display: inline-block; vertical-align: top; margin-left: 8px;">
            <strong style="display: block; font-size: 13px;">${item.name}</strong>
            <span style="font-size: 12px; color: #666;">
              Qty: ${quantity} × ${formattedSRP} = <strong>${formattedItemTotal}</strong>
            </span>
          </div>
          <a href="javascript:void(0);" class="del-goods" title="Remove item" style="float: right;">🗑️</a>
        </li>
      `;
        $scroller.append(li);
      });

      const formattedTotalPrice = totalPrice.toLocaleString("en-PH", {
        style: "currency",
        currency: "PHP",
      });

      $count.text(`${cart.length} item${cart.length !== 1 ? "s" : ""}`);
      $value.text(formattedTotalPrice);

      // Delete item with Swal confirmation and animation
      $(".del-goods")
        .off("click")
        .on("click", function () {
          const $li = $(this).closest("li");
          const index = $li.data("index");

          Swal.fire({
            title: "Remove item?",
            text: "Are you sure you want to remove this item from the cart?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e74c3c",
            cancelButtonColor: "#aaa",
            confirmButtonText: "Yes, remove it",
          }).then((result) => {
            if (result.isConfirmed) {
              $li.slideUp(300, () => {
                const updatedCart = cart.filter((_, i) => i !== index);
                localStorage.setItem("cartItems", JSON.stringify(updatedCart));
                renderCart();
              });
            }
          });
        });
    }
  }

  $(document).on("click", "#product-pop-up .btn-primary", function (e) {
    e.preventDefault();

    const $modal = $("#product-pop-up");
    const productId = $modal.data("id");
    const productName = $modal.find("h2").text().trim();
    const productImage = $modal.find(".product-main-image img").attr("src");
    const productPriceText = $modal
      .find(".price em span")
      .text()
      .replace("₱", "")
      .replace(",", "")
      .trim();
    const productPrice = parseFloat(productPriceText);
    const availableQty = parseInt($modal.find("#available-stock").text());
    const quantityToAdd = parseInt($modal.find("#product-quantity").val());

    if (!productId || isNaN(quantityToAdd) || quantityToAdd < 1) {
      toastr.warning("Invalid product or quantity.");
      return;
    }

    let cart = JSON.parse(localStorage.getItem("cartItems")) || [];
    const existingIndex = cart.findIndex((item) => item.id === productId);

    let totalRequestedQty = quantityToAdd;
    let existingQuantity = 0;

    if (existingIndex > -1) {
      existingQuantity = cart[existingIndex].quantity;
      totalRequestedQty += existingQuantity;
    }

    if (totalRequestedQty > availableQty) {
      toastr.warning(
        `Cannot add ${quantityToAdd} more of "${productName}".<br>
      Only <strong>${availableQty}</strong> in stock.<br>
      Your cart already contains <strong>${existingQuantity}</strong>.<br>
      Please reduce the quantity.`,
        "Stock Limit Exceeded",
        {
          allowHtml: true,
        }
      );
      return;
    }

    if (existingIndex > -1) {
      cart[existingIndex].quantity += quantityToAdd;
    } else {
      cart.push({
        id: productId,
        name: productName,
        image: productImage,
        srp: productPrice,
        quantity: quantityToAdd,
        availableQty: availableQty,
      });
    }

    localStorage.setItem("cartItems", JSON.stringify(cart));
    renderCart(); // Optional: refresh mini-cart UI

    // Notify the user about the added quantity and existing cart content
    toastr.success(
      `Added <strong>${quantityToAdd}</strong> of "${productName}" to your cart.<br>
    Your cart now contains <strong>${totalRequestedQty}</strong> of this item.`,
      "Added to Cart",
      {
        allowHtml: true,
      }
    );

    // Reset quantity input to 1
    $("#product-pop-up #product-quantity").val(1);

    // Optional: Reset other content like description, price, etc.
    $("#product-pop-up h2").text(""); // Reset name
    $("#product-pop-up .price strong").html(""); // Reset price
    $("#product-pop-up .price em span").text(""); // Reset SRP
    $("#product-pop-up #available-stock").text(""); // Reset stock

    // Close the modal with fancybox
    $.fancybox.close();
    // You can now stop the interval or perform other cleanup tasks
    if (stockInterval) {
      clearInterval(stockInterval);
      stockInterval = null;
      LoadQuantity = false;
      console.log("Interval cleared.");
    }
  });

  $(document).on("afterClose.fb", function () {
    if (stockInterval) {
      clearInterval(stockInterval);
      stockInterval = null;
      LoadQuantity = false;
      console.log("Interval cleared.");
    }
  });
}
