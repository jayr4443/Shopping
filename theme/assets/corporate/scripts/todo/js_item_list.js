$(function () {
  if (page == "items") {
    const user = JSON.parse(localStorage.getItem("user"));
    $(document).ready(function () {
      $(".fancybox-button").fancybox({
        openEffect: "elastic",
        closeEffect: "fade",
        helpers: {
          title: {
            type: "inside",
          },
        },
      });
    });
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

    // add stock
    $(document).on("click", ".add-stock-btn", function () {
      const itemId = $(this).data("id");
      $("#stockItemId").val(itemId);
      $("#add-stock-pop-up").modal("show");
    });

   $("#addStockForm").on("submit", function (e) {
  e.preventDefault();

  const formData = $(this).serialize() + "&action=add_stock";

  Swal.fire({
    title: "Confirm Add Stock?",
    text: "Are you sure you want to add this stock?",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#28a745",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, Add Stock",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "includes/queries/q_item_list.php",
        type: "POST",
        data: formData,
        dataType: "json",
        success: function (response) {
          console.log(response);
          if (response.success) {
            toastr.success(response.message);
            $("#add-stock-pop-up").modal("hide");
            $("#addStockForm")[0].reset();

            // Call loadItems AFTER modal is hidden
            setTimeout(() => {
              loadItems();
            }, 300); // Slight delay to ensure modal animation completes
          } else {
            toastr.error(response.message || "An error occurred.");
          }
        },
        error: function (xhr) {
          let errorMsg = "AJAX request failed.";
          if (xhr.responseText) {
            try {
              const err = JSON.parse(xhr.responseText);
              errorMsg = err.message || errorMsg;
            } catch {
              errorMsg = xhr.responseText;
            }
          }
          toastr.error(errorMsg);
        },
      });
    }
  });
});


     // export
    $(document).on("click", "#item_refresh", function () {
        loadItems(); // Optional reload
    });

    // export
    $(document).on("click", ".download-template", function () {
      const templateType = $(this).data("template");

      // This maps to your PHP file
      let url = "";

      if (templateType === "item") {
        url = "includes/export/export_item_list.php";
      } else if (templateType === "stock") {
        url = "includes/export/export_stock.php";
      }

      const link = document.createElement("a");
      link.href = url;
      link.setAttribute("download", "");
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });

    let cropper;
    let croppedBlob;

    $("#item-image-upload").on("change", function (e) {
      const file = e.target.files[0];
      const reader = new FileReader();

      reader.onload = function (e) {
        $("#image-to-crop").attr("src", e.target.result);
        $("#crop-modal").modal("show");
      };

      reader.readAsDataURL(file);
    });

    // Initialize cropper when modal opens
    $("#crop-modal").on("shown.bs.modal", function () {
      const image = document.getElementById("image-to-crop");
      cropper = new Cropper(image, {
        aspectRatio: 600 / 800,
        viewMode: 1,
        autoCropArea: 1,
        responsive: true,
      });
      $("#add-item-pop-up").css("overflow", "hidden"); // Prevent background scroll
    });
    // When crop modal is hidden, restore scroll on the parent modal
    $("#crop-modal").on("hidden.bs.modal", function () {
      $("body").addClass("modal-open"); // Re-add Bootstrap's class
      $("#add-item-pop-up").css("overflow", "auto"); // Enable scrolling
    });

    // Handle crop and save
    $("#crop-confirm").click(function () {
      const canvas = cropper.getCroppedCanvas({
        width: 600,
        height: 800,
      });

      canvas.toBlob(function (blob) {
        croppedBlob = blob;

        // Show cropped preview
        const url = URL.createObjectURL(blob);
        $("#preview-image").attr("src", url);

        $("#crop-modal").modal("hide");
        cropper.destroy();
      }, "image/jpeg");
    });
    function toggleUploadButton() {
      const fileSelected = $("#bulk-file").val() !== "";
      const typeSelected = $("#upload-type").val() !== null;

      if (fileSelected && typeSelected) {
        $("#upload-btn").prop("disabled", false);
      } else {
        $("#upload-btn").prop("disabled", true);
      }
    }

    // Call it on change
    $("#bulk-file, #upload-type").on("change", toggleUploadButton);

    // Initialize on modal show
    $("#bulk-upload-modal").on("shown.bs.modal", function () {
      toggleUploadButton(); // check immediately
    });

    // Also reset on modal hide
    $("#bulk-upload-modal").on("hidden.bs.modal", function () {
      $("#bulk-upload-form")[0].reset();
      $("#upload-btn").prop("disabled", true);
    });
    $("#upload-btn").on("click", function (e) {
      e.preventDefault();

      const uploadType = $("#upload-type").val();
      const formData = new FormData($("#bulk-upload-form")[0]);

      let url = "";

      if (uploadType === "item") {
        url = "includes/uploads/upload_item_list.php";
      } else if (uploadType === "stock") {
        url = "includes/uploads/upload_stock.php";
      } else {
        alert("Please select an upload type.");
        return;
      }
      // Append added_by dynamically (example: from a hidden input or session variable)
      formData.append("added_by", user.display_name); // assume you have <input type="hidden" id="added-by">

      $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
          $("#upload-btn").prop("disabled", true).text("Uploading...");
        },
        success: function (response) {
          $("#upload-btn").prop("disabled", false).text("Upload");
          $("#bulk-upload-modal").modal("hide");

          let res = {};
          try {
            res = JSON.parse(response);
          } catch (e) {
            alert("Unexpected response: " + response);
            return;
          }

          if (uploadType === "stock") {
            console.log("Inserted rows:", res.inserted);
            console.log("Errors:", res.errors);

            let msg = `Inserted: ${res.inserted.length} rows\nErrors: ${res.errors.length}`;
            alert(msg);
          } else {
            alert(
              `Inserted: ${res.inserted.length}, Updated: ${res.updated.length}, Errors: ${res.errors.length}`
            );
          }
          loadItems()
        },
        error: function () {
          $("#upload-btn").prop("disabled", false).text("Upload");
          alert("Something went wrong. Try again.");
        },
      });
    });

  function loadItems() {
  console.log("loadItems() is being called");

  // Destroy DataTable BEFORE changing the HTML
  if ($.fn.DataTable.isDataTable("#itemTable")) {
    $("#itemTable").DataTable().destroy();
  }

  $.ajax({
    url: "includes/queries/q_item_list.php",
    type: "POST",
    data: { action: "getitems" },
    success: function (response) {
      $("#itemTableBody").html(response); // Update the HTML AFTER destroying

      // Reinitialize DataTable
      $("#itemTable").DataTable({
        responsive: true,
        pageLength: 10,
        lengthChange: true,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false,
      });
    },
    error: function (xhr) {
      console.error("Failed to load items:", xhr.responseText);
      toastr.error("Failed to load items.");
    }
  });
}


    loadItems(); // initial load

    // FOR THE MAINTENACE OF ITEMS INSERT MANUAL
    $(document).ready(function () {
      // Trigger the Add New Item modal (via Bootstrap)
      $("#open-add-item-modal").on("click", function () {
        // Reset fields if needed
        $("#item-id").val("");
        $("#item-code").val("");
        $("#item-name").val("");
        $("#item-description").val("");
        $("#item-category").val("Electronics");
        $("#item-uom").val("");
        $("#item-price").val("");
        $("#item-srp").val("");
        $("#item-image-upload").val("");
        $("#preview-image").attr("src", "includes/images/noimg.jpg");
        // $('#save-item-btn').prop('disabled', true); // Optional reset
        toggleSaveButton();
        // Show modal
        $("#add-item-pop-up").modal("show");
      });
      // Open modal with data for editing
      $(document).on("click", ".edit-btn", function () {
        const row = $(this).closest("tr");

        const id = $(this).data("id");
        const code = row.find(".goods-page-code h4").text().trim();
        const name = row.find(".goods-page-item h4").text().trim();
        const description = row
          .find(".goods-page-description h4")
          .text()
          .trim();
        const unit = row.find(".goods-page-unit h4").text().trim();
        const category = row.find(".goods-page-category span").text().trim();

        // Fetch all prices and determine correct indices
        const prices = row.find(".goods-page-price");
        const price = prices.eq(1).text().replace(/[₱,]/g, "").trim(); // Second td
        const srp = prices.eq(2).text().replace(/[₱,]/g, "").trim(); // Third td

        const imageSrc = row.find(".goods-page-image img").attr("src");

        // Update modal title and fields
        $("#addItemModalLabel").text("Edit Item");
        $("#item-id").val(id);
        $("#item-code").val(code); // <-- Added
        $("#item-name").val(name);
        $("#item-description").val(description);
        $("#item-category").val(category);
        $("#item-uom").val(unit);
        $("#item-price").val(price);
        $("#item-srp").val(srp);

        // Image preview reset
        $("#preview-image").attr(
          "src",
          imageSrc || "includes/images/noimg.jpg"
        );
        $("#item-image-upload").val(""); // Clear file input

        // Show modal
        $("#add-item-pop-up").modal("show");
      });

      $(document).on("click", ".delete-btn", function (e) {
        e.preventDefault();

        const itemId = $(this).data("id");

        if (confirm("Are you sure you want to delete this item?")) {
          $.ajax({
            url: "includes/queries/q_item_list.php",
            type: "POST",
            data: { id: itemId, action: "delete_item" },
            success: function (response) {
              alert(response);
              loadItems(); // initial load
              // location.reload(); // Refresh the page or update the table
            },
            error: function () {
              alert("Error deleting item.");
            },
          });
        }
      });

      function toggleSaveButton() {
        // alert("HDFSJKGDFJG")
        const code = $("#item-code").val().trim();
        const name = $("#item-name").val().trim();
        const desc = $("#item-description").val().trim();
        const category = $("#item-category").val();
        const uom = $("#item-uom").val();
        const price = $("#item-price").val().trim();
        const srp = $("#item-srp").val().trim();

        const allFilled =
          code && name && desc && category && uom && price && srp;
        $("#save-item-btn").prop("disabled", !allFilled);
      }

      // Trigger validation on input or change
      $(
        "#item-name, #item-description, #item-category, #item-price, #item-srp"
      ).on("input change", toggleSaveButton);

      // // Reset modal and disable button on close
      // $("#add-item-pop-up").on("hidden.bs.modal", function () {
      //   $("#item-code").prop("disabled", false);
      //   $(this).find("input, textarea, select").val("");
      //   $("#item-image-upload").val("");
      //   $("#preview-image").attr("src", "includes/images/noimg.jpg");
      //   toggleSaveButton()
      //   // $("#save-item-btn").prop("disabled", true);
      // });
      $("#save-item-btn").click(function () {
        Swal.fire({
          title: "Save Item?",
          text: "Do you want to save this item?",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, save it",
          cancelButtonText: "Cancel",
          reverseButtons: true,
        }).then((result) => {
          if (result.isConfirmed) {
            const formData = new FormData();

            // Append form data
            formData.append("item_id", $("#item-id").val());
            formData.append("item_code", $("#item-code").val());
            formData.append("item_name", $("#item-name").val());
            formData.append("item_description", $("#item-description").val());
            formData.append("item_category", $("#item-category").val());
            formData.append("item_uom", $("#item-uom").val());
            formData.append("item_price", $("#item-price").val());
            formData.append("item_srp", $("#item-srp").val());
            formData.append("added_by", user.display_name);

            // Image handling
            if (typeof croppedBlob !== "undefined" && croppedBlob !== null) {
              formData.append("item_image", croppedBlob, "cropped.jpg");
            } else {
              const itemImage = $("#item-image-upload")[0].files[0];
              if (itemImage) {
                formData.append("item_image", itemImage);
              }
            }

            formData.append("action", "manualsaveitem");

            // AJAX call
            $.ajax({
              url: "includes/queries/q_item_list.php",
              type: "POST",
              data: formData,
              processData: false,
              contentType: false,
              success: function (response) {
                const res = JSON.parse(response); // Parse JSON response
                if (res.status === "success") {
                  toastr.success(res.data.message); // Success response
                  loadItems(); // Refresh item list
                  $("#add-item-pop-up").modal("hide");
                } else if (res.status === "error") {
                  toastr.error(res.data.message); // Error response
                }
              },
              error: function (xhr, status, error) {
                toastr.error(
                  "An unexpected error occurred while saving the item."
                );
                console.error(xhr.responseText);
              },
            });
          }
        });
      });

      // Preview uploaded image when file is selected
      $("#item-image-upload").on("change", function (e) {
        const reader = new FileReader();
        reader.onload = function (e) {
          $("#preview-image").attr("src", e.target.result);
        };
        reader.readAsDataURL(this.files[0]);
      });

      // // Handle Save Item functionality
      // $("#save-item-btn").on("click", function () {
      //   const itemName = $("#item-name").val();
      //   const itemDescription = $("#item-description").val();
      //   const itemCategory = $("#item-category").val();
      //   const itemPrice = $("#item-price").val();
      //   const itemSPR = $("#item-srp").val();
      //   if (
      //     !itemName ||
      //     !itemDescription ||
      //     !itemCategory ||
      //     !itemPrice ||
      //     !itemSPR
      //   ) {
      //     alert("Please fill all fields.");
      //     // loadItems();
      //     return;
      //   }
      //   // Save the item to the database or perform the necessary action
      //   alert("Item saved successfully.");
      //   // Close the modal
      //   $("#add-item-pop-up").modal("hide");
      // });
    });
  }
});
