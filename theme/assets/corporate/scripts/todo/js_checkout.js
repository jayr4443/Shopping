if (page == "checkout") {
  console.log("check out lang to ");
  $(document).ready(function () {
    const user = JSON.parse(localStorage.getItem("user"));

    if (user) {
      // Set and disable if value exists
      if (user.display_name) {
        $("#full-name")
          .val(user.display_name)
          .prop("disabled", true)
          .after('<small class="text-muted">Auto-filled from login</small>');
      }

      if (user.employee_no) {
        $("#id-number")
          .val(user.employee_no)
          .prop("disabled", true)
          .after('<small class="text-muted">Auto-filled from login</small>');
      }

      if (user.telephone) {
        $("#contact-no")
          .val(user.telephone)
          .prop("disabled", true)
          .after('<small class="text-muted">Auto-filled from login</small>');
      } else {
        $("#contact-no").prop("disabled", false);
      }

      if (user.email) {
        $("#email")
          .val(user.email)
          .prop("disabled", true)
          .after('<small class="text-muted">Auto-filled from login</small>');
      }
    }
  });

  $(document).ready(function () {
    $('input[name="payment-method"]').change(function () {
      if ($(this).val() === "Salary Deduction") {
        $("#terms-wrapper").slideDown();
      } else {
        $("#terms-wrapper").slideUp();
        $("#payment-terms").val("");
      }
    });
  });
  const phpFormatter = new Intl.NumberFormat("en-PH", {
    style: "currency",
    currency: "PHP",
    minimumFractionDigits: 2,
  });

  let cart = JSON.parse(localStorage.getItem("cartItems")) || [];
  const $checkoutTable = $("#checkout-table-body");
  const $confirmBtn = $("#button-confirm");

  function renderCheckout() {
    $checkoutTable.empty();
    let total = 0;
    let hasStockIssue = false;

    cart.forEach((item, index) => {
      const itemTotal = item.srp * item.quantity;
      total += itemTotal;

      const row = `
        <tr data-id="${item.id}">
          <td class="goods-page-image">
            <a href="javascript:;"><img src="${item.image}" alt="${
        item.name
      }" style="width:80px;"></a>
          </td>
          <td class="goods-page-description">
            <h3><a href="#">${item.name}</a></h3>
            <p><strong>Item ${index + 1}</strong></p>
            <em id="checkout-stock-${item.id}">Checking stock...</em>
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
            itemTotal
          )}</strong></td>
        </tr>
      `;

      $checkoutTable.append(row);
      checkCheckoutStock(item);
    });

    $("#checkout-total-price").html(phpFormatter.format(total));
  }

  function checkCheckoutStock(item) {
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
        const $row = $(`tr[data-id="${item.id}"]`);
        const $stockElem = $(`#checkout-stock-${item.id}`);
        const $totalElem = $row.find(".goods-page-total");

        $row.data("available", available);

        // Remove item if stock is 0 or less
        if (available <= 0) {
          toastr.warning(
            `${item.name} is out of stock and has been removed from your cart.`
          );
          cart = cart.filter((i) => i.id !== item.id);
          localStorage.setItem("cartItems", JSON.stringify(cart));
          renderCheckout();
          renderCart(); // You must define a renderCart for checkout page too
          return;
        }

        if (item.quantity > available) {
          $stockElem.html(
            `<span style="color:red;">Only ${available} left!</span>`
          );
          $confirmBtn.prop("disabled", true).addClass("disabled");
          $totalElem.css("color", "red");
        } else {
          $stockElem.html(
            `<span style="color:green;">In stock: ${available}</span>`
          );
          $totalElem.css("color", "");
          if (!cart.some((ci) => ci.quantity > available)) {
            $confirmBtn.prop("disabled", false).removeClass("disabled");
          }
        }
      },
      error: function () {
        $(`#checkout-stock-${item.id}`).html(
          `<span style="color:red;">Error</span>`
        );
      },
    });
  }

  // Quantity Increase
  $checkoutTable.on("click", ".quantity-up", function () {
    const $row = $(this).closest("tr");
    const id = $row.data("id");
    const item = cart.find((i) => i.id === id);
    const available = $row.data("available");

    if (item.quantity < available) {
      item.quantity++;
      localStorage.setItem("cartItems", JSON.stringify(cart));
      renderCheckout();
      renderCart();
    }
  });

  // Quantity Decrease
  $checkoutTable.on("click", ".quantity-down", function () {
    const $row = $(this).closest("tr");
    const id = $row.data("id");
    const item = cart.find((i) => i.id === id);

    if (item.quantity > 1) {
      item.quantity--;
      localStorage.setItem("cartItems", JSON.stringify(cart));
      renderCheckout();
      renderCart();
    }
  });

  // Load and start rendering
  renderCheckout();

  // Optional: Check stock every few seconds
  setInterval(() => {
    cart.forEach((item) => checkCheckoutStock(item));
  }, 500); // every 3 seconds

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
              $li.slideUp(1000, () => {
                const updatedCart = cart.filter((_, i) => i !== index);
                localStorage.setItem("cartItems", JSON.stringify(updatedCart));
                renderCart();
              });
            }
          });
        });
    }
  }

  // Show/hide terms based on payment method
  $('input[name="payment-method"]').on("change", function () {
    if ($(this).val() === "Salary Deduction") {
      $("#terms-wrapper").slideDown();
    } else {
      $("#terms-wrapper").slideUp();
      $("#payment-terms").val("");
    }
  });

  $("#button-confirm").on("click", function (e) {
    e.preventDefault();

    const fullName = $("#full-name").val().trim();
    const idNumber = $("#id-number").val().trim();
    const contactNo = $("#contact-no").val().trim();
    const email = $("#email").val().trim();
    const paymentLabel = $('input[name="payment-method"]:checked').val();
    const terms = $("#payment-terms").val();
    const comments = $("#order-comment").val().trim();
    const items = getCheckoutItems();
    const totalAmount = $("#checkout-total-price")
      .text()
      .replace(/[₱,]/g, "")
      .trim();

    if (!fullName || !idNumber || !contactNo || !email || !paymentLabel) {
      toastr.warning("Please complete all required fields.");
      return;
    }

    if (paymentLabel === "Salary Deduction" && !terms) {
      toastr.warning("Please select terms for salary deduction.");
      return;
    }

    if (items.length === 0) {
      toastr.warning("No items in the cart.");
      return;
    }

    Swal.fire({
      title: "Are you sure?",
      text: "Do you want to confirm this order?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, confirm it!",
      cancelButtonText: "Cancel",
    }).then((result) => {
      if (result.isConfirmed) {
        const user = JSON.parse(localStorage.getItem("user"));
  // Show loading while waiting for AJAX
  Swal.fire({
    title: "Please wait...",
    text: "Updating reservation status...",
    allowOutsideClick: false,
    didOpen: () => {
      Swal.showLoading();
    }
  });
        $.ajax({
          url: "includes/queries/q_checkout.php",
          type: "POST",
          data: {
            empid: user.id,
            empno: idNumber,
            // empname: user.display_name,
            department: "", // optional
            telephone: contactNo,
            paymentLabel: paymentLabel,
            terms: terms,
            comments: comments,
            totalAmount: totalAmount,
            items: JSON.stringify(items),
          },
          success: function (response) {
            console.log(response);
            let res;
          
            try {
              res = JSON.parse(response);
            } catch (err) {
              toastr.error("Invalid response from server.");
              return;
            }
          
            if (res.success) {
              user.employee_no = idNumber;
              user.department = "";
              user.telephone = contactNo;
              localStorage.setItem("user", JSON.stringify(user));
          
              Swal.fire({
                icon: "success",
                title: "Order Confirmed",
                html: `Your reservation has been placed.<br><strong>Reference No:</strong> <code>${res.data.reserve_no}</code>`,
                confirmButtonText: "OK",
              }).then(() => {
                localStorage.removeItem("cartItems");
                location.replace("?page=shop");
              });
            } else {
              // If items were not inserted (stock issues or DB error)
              if (Array.isArray(res.data) && res.data.length > 0) {
                let errorList = "<ul style='text-align:left'>";
                res.data.forEach((item) => {
                  errorList += `<li><strong>${item.item_name || "Item"}:</strong> ${item.reason}</li>`;
                });
                errorList += "</ul>";
          
                Swal.fire({
                  icon: "error",
                  title: "Order Partially Failed",
                  html: `<p>${res.message}</p>${errorList}`,
                  confirmButtonText: "OK",
                });
              } else {
                toastr.error(res.message || "Failed to confirm order.");
              }
            }
          }
          ,
          error: function () {
            toastr.error("An unexpected error occurred.");
          },
        });
      }
    });
  });

  function getCheckoutItems() {
    const items = [];
    $("#checkout-table-body tr").each(function () {
      const refNo = $(this).find(".goods-page-ref-no").text().trim();
      const quantity = parseInt(
        $(this).find(".goods-page-quantity input").val()
      );
      const price = parseFloat(
        $(this).find(".goods-page-price").text().replace(/[₱,]/g, "").trim()
      );

      // Extract item name from the h3 > a
      const name = $(this).find(".goods-page-description h3 a").text().trim();

      items.push({ refNo, quantity, price, name });
    });
    return items;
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
                localStorage.setItem("cartItems", JSON.stringify(updatedCart));
                renderCart();
              });
            }
          });
        });
    }
  }
}
