$(document).ready(function () {
  
  toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-bottom-center",
    timeOut: "5000",
    extendedTimeOut: "1000",
    showEasing: "swing",
    hideEasing: "linear",
    showMethod: "fadeIn",
    hideMethod: "fadeOut",
  };

  $(document).ready(function () {
    const page = window.location.search.split("page=")[1] || "Home";
    const formattedPage = page.charAt(0).toUpperCase() + page.slice(1);
    document.title = `${formattedPage} | E Sopping`;
  });

  let page_url = window.location.pathname.split("/").pop();
  console.log(page_url);

  const user = JSON.parse(localStorage.getItem("user"));
  if (user?.level !== "Admin") {
    const dashboard = document.getElementById("dashboard");
    const itemsView = document.getElementById("itemsView");
    const reserveli = document.getElementById("reserveli");
    const exportExcelBtn = document.getElementById("exportExcelBtn");
  
  
    if (dashboard) dashboard.style.display = "none";
    if (itemsView) itemsView.style.display = "none";
    if ( user?.employee_no == "") {
      reserveli.style.display = "none";
    }
    if (exportExcelBtn) {
      exportExcelBtn.disabled = true;
      exportExcelBtn.style.cssText += `
        opacity: 0.5;
        cursor: not-allowed;
      `;
      exportExcelBtn.title = "Only admins can export data.";
    }
  }
  
  // Check if user is null or an empty object
  if (!user || Object.keys(user).length === 0) {
    window.location.replace("login.php"); // fixed typo and syntax
  } else {
    // User is logged in, continue with your logic

    $("#account-name").text(user.display_name);
  }

  $(document).on("click", "#logout-link", function (e) {
    e.preventDefault();

    Swal.fire({
      title: "Are you sure?",
      text: "You will be logged out.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Yes, log out",
    }).then((result) => {
      if (result.isConfirmed) {
        localStorage.removeItem("user");
        window.location.replace("login.php");
      }
    });
  });

  if (["reserved", "items", "dashboard", "shop"].includes(page)) {
    renderCart();
  }
  const navItems = {
    dashboard: document.getElementById("dashboard"),
    items: document.getElementById("itemsView"),
    reserved: document.querySelector('a[href="?page=reserved"]')?.parentElement,
  };

  if (navItems[page]) {
    navItems[page].classList.add("active");
  }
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
});
