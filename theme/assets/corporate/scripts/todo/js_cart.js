$(document).ready(function () {
  if (page == "cart") {
    console.log("cartlang to");
    const phpFormatter = new Intl.NumberFormat("en-PH", {
      style: "currency",
      currency: "PHP",
      minimumFractionDigits: 2,
    });

    let cart = JSON.parse(localStorage.getItem("cartItems")) || [];
    const $cartTable = $("#cart-table-body");
    const $checkoutBtn = $('a.btn.btn-primary:contains("Checkout")');

    const shipping = 0;

    function renderCarttable() {
      $cartTable.empty();
      let subtotal = 0;
      let hasStockIssue = false;

      cart.forEach((item, index) => {
        const total = item.srp * item.quantity;
        subtotal += total;

        const row = `
          <tr data-id="${item.id}">
            <td class="goods-page-image">
              <a href="javascript:;"><img src="${item.image}" alt="${
          item.name
        }" style="width:80px; height:auto;"></a>
            </td>
            <td class="goods-page-description">
              <h3><a href="javascript:;">${item.name}</a></h3>
              <p><strong>Item ${index + 1}</strong></p>
              <em id="stock-${item.id}">Checking stock...</em>
            </td>
            <td class="goods-page-ref-no">${item.id}</td>
            <td class="goods-page-quantity">
              <div class="product-quantity">
                <div class="input-group input-group-sm">
                  <span class="input-group-btn">
                    <button class="btn quantity-down" type="button"><i class="fa fa-angle-down"></i></button>
                  </span>
                  <input type="text" value="${
                    item.quantity
                  }" readonly class="form-control input-sm quantity-input">
                  <span class="input-group-btn">
                    <button class="btn quantity-up" type="button"><i class="fa fa-angle-up"></i></button>
                  </span>
                </div>
              </div>
            </td>
         <td class="goods-page-price"><strong>${phpFormatter.format(
           item.srp
         )}</strong></td>
<td class="goods-page-total"><strong class="total-amount">${phpFormatter.format(
          total
        )}</strong></td>

            <td class="del-goods-col"><a class="del-goods" href="javascript:;" data-id="${
              item.id
            }">&nbsp;</a></td>
          </tr>
        `;

        $cartTable.append(row);
        checkStock(item);
      });

      const total = subtotal + shipping;
      $(".shopping-total .price").eq(0).html(phpFormatter.format(subtotal));
      $(".shopping-total .price").eq(2).html(phpFormatter.format(total));
    }

    function checkStock(item) {
      $.ajax({
        url: "includes/queries/q_shopItems.php",
        method: "POST",
        dataType: "json",
        data: {
          action: "get_item_stock",
          item_id: item.id,
        },
        success: function (response) {
          const available = parseInt(response[0]?.available_stock || 0, 10);
          const $stockElem = $(`#stock-${item.id}`);
          const $row = $(`tr[data-id="${item.id}"]`);
          const $totalElem = $row.find(".goods-page-total");

          // If stock is 0 or less, remove and notify
          if (available <= 0) {
            toastr.warning(
              `${item.name} is out of stock and has been removed from your cart.`
            );
            cart = cart.filter((i) => i.id !== item.id);
            localStorage.setItem("cartItems", JSON.stringify(cart));
            renderCarttable();
            renderCart();
            return;
          }

          // Normal stock check
          if (item.quantity > available) {
            $stockElem.html(
              `<span style="color:red;">Only ${available} left!</span>`
            );
            $checkoutBtn.prop("disabled", true).addClass("disabled");
            $totalElem.css({ color: "red", fontWeight: "bold" });
          } else {
            $stockElem.html(
              `<span style="color:green;">In stock: ${available}</span>`
            );
            $totalElem.css("color", "");
            if (!cart.some((ci) => ci.quantity > available)) {
              $checkoutBtn.prop("disabled", false).removeClass("disabled");
            }
          }

          $row.data("available", available);
        },
        error: function () {
          $(`#stock-${item.id}`).html(`<span style="color:red;">Error</span>`);
        },
      });
    }

    // Event: Increase Quantity
    $cartTable.on("click", ".quantity-up", function () {
      const $row = $(this).closest("tr");
      const id = $row.data("id");
      const item = cart.find((i) => i.id === id);
      const available = $row.data("available");

      if (item.quantity < available) {
        item.quantity++;
        localStorage.setItem("cartItems", JSON.stringify(cart));
        renderCarttable();
        renderCart();
      }
    });

    // Event: Decrease Quantity
    $cartTable.on("click", ".quantity-down", function () {
      const $row = $(this).closest("tr");
      const id = $row.data("id");
      const item = cart.find((i) => i.id === id);

      if (item.quantity > 1) {
        item.quantity--;
        localStorage.setItem("cartItems", JSON.stringify(cart));
        renderCarttable();
        renderCart();
      }
    });

    // Event: Delete Item
    $cartTable.on("click", ".del-goods", function () {
      const id = $(this).data("id");
      cart = cart.filter((item) => item.id !== id);
      localStorage.setItem("cartItems", JSON.stringify(cart));
      renderCarttable();
      renderCart();
    });

    // Initial load
    renderCarttable();
    renderCart();

    // Real-time stock re-check
    setInterval(() => {
      cart.forEach((item) => checkStock(item));
    }, 500); // every 5 seconds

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
        location.replace("?page=shop"); // redirect to shop page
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
                  localStorage.setItem(
                    "cartItems",
                    JSON.stringify(updatedCart)
                  );
                  renderCart();
                });
              }
            });
          });
      }
    }
  }
});
