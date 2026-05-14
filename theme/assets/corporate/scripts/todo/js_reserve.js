$(document).ready(function () {
  if (page == "reserved") {
    const user = JSON.parse(localStorage.getItem("user"));
    if (user.level === "Admin") {
      $("#searchEmployeeNo").val("").prop("disabled", false); // clear and enable input
    } else {
      $("#searchEmployeeNo").val(user.employee_no).prop("disabled", true); // fill and disable input
    }

$(document).on("click", ".btn-change-status", function () {
  const reserveNo = $(this).data("reserve");
  const currentStatus = $(this).data("current");
  const empid = $(this).data("empid");

  // If already Closed, disable button
  if (currentStatus === "Closed") {
    return; // prevent modal from opening
  }

  let inputOptions = {
    Reserved: "Reserved",
    "For Claim": "For Claim",
    Closed: "Closed",
  };

  let disabledOptions = [];

  // Logic to disable based on current status
  if (currentStatus === "Reserved") {
    disabledOptions.push("Reserved");
  } else if (currentStatus === "For Claim") {
    disabledOptions.push("Reserved", "For Claim");
  }

 Swal.fire({
  title: "Change Reservation Status",
  html: `
    <div class="swal-custom-content text-left">
      <div class="form-group">
        <label for="status-select"><b>Status:</b></label>
        <select id="status-select" class="swal2-select w-100">
          ${Object.entries(inputOptions)
            .map(
              ([val, label]) =>
                `<option value="${val}" 
                    ${disabledOptions.includes(val) ? "disabled" : ""} 
                    ${val === currentStatus ? "selected" : ""}>
                    ${label}
                </option>`
            )
            .join("")}
        </select>
      </div>
      <div id="extra-fields" class="mt-2"></div>
    </div>
  `,
    customClass: {
      popup: "swal-no-scroll",
    },
    showCancelButton: true,
    confirmButtonText: "Change",
    cancelButtonText: "Cancel",
    didOpen: () => {
      $("#status-select").on("change", function () {
        const selected = $(this).val();
        let extraHtml = "";

        if (selected === "For Claim") {
          extraHtml = `
              <div class="form-group">
                <label for="instruction_for_claim"><b>Instruction for Claim:</b></label>
                <textarea id="instruction_for_claim" class="swal2-textarea w-100" placeholder="Enter instruction here..."></textarea>
              </div>
            `;
        } else if (selected === "Closed") {
          extraHtml = `
              <div class="form-group">
                <label for="remarks"><b>Remarks:</b></label>
                <textarea id="remarks" class="swal2-textarea w-100" placeholder="Enter remarks..."></textarea>
              </div>
              <div class="form-group">
                <label for="closed_type"><b>Closure Option:</b></label>
                <select id="closed_type" class="swal2-select w-100">
                  <option value="">Select closure type</option>
                  <option value="Completed">Completed</option>
                  <option value="Canceled">Canceled</option>
                </select>
              </div>
            `;
        }

        $("#extra-fields").html(extraHtml);
      });
    },
    preConfirm: () => {
      const status = $("#status-select").val();
      if (!status) {
        Swal.showValidationMessage("Please select a status.");
        return false;
      }

      let additionalData = {};

      if (status === "For Claim") {
        const instruction = $("#instruction_for_claim").val().trim();
        if (!instruction) {
          Swal.showValidationMessage("Instruction for Claim is required.");
          return false;
        }
        additionalData.instruction_for_claim = instruction;
      } else if (status === "Closed") {
        const remarks = $("#remarks").val().trim();
        const closedType = $("#closed_type").val();

        if (!remarks) {
          Swal.showValidationMessage("Remarks are required.");
          return false;
        }
        if (!closedType) {
          Swal.showValidationMessage("Closure type is required.");
          return false;
        }

        additionalData.remarks = remarks;
        additionalData.closed_type = closedType;
      }

      return {
        status,
        ...additionalData,
      };
    },
  }).then((result) => {
    if (result.isConfirmed && result.value) {
      let items = [];

      if (result.value.closed_type === "Canceled") {
        $(`#collapse${reserveNo}`)
          .find("tbody tr")
          .each(function () {
            const id = $(this).find("td").eq(0).text().trim();
            const qty = $(this).find("td").eq(4).text().trim();

            if (id && qty) {
              items.push({
                id,
                qty,
              });
            }
          });
      }

      Swal.fire({
        title: "Please wait...",
        text: "Updating reservation status...",
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      $.ajax({
        url: "includes/queries/q_reserve.php",
        method: "POST",
        data: {
          action: "changeStatus",
          reserveNo: reserveNo,
          empid: empid,
          status: result.value.status,
          instruction_for_claim: result.value.instruction_for_claim || "",
          remarks: result.value.remarks || "",
          closed_type: result.value.closed_type || "",
          canceled_items: JSON.stringify(items),
          modifiedBy: user.display_name,
        },
        success: function (response) {
          let res;
          try {
            res = JSON.parse(response);
          } catch (e) {
            Swal.fire("Error!", "Invalid response from server.", "error");
            return;
          }

          if (res.status === "success") {
            Swal.fire({
              title: "Updated!",
              text: res.message || "Status updated successfully.",
              icon: "success",
              timer: 2000,
              showConfirmButton: false,
            }).then(() => {
              loadReservations();
            });
          } else {
            Swal.fire("Error!", res.message || "Failed to update.", "error");
          }
        },
        error: function () {
          Swal.fire("Error!", "AJAX request failed.", "error");
        },
      });
    }
  });
});

    $("#exportExcelBtn").click(function () {
      const reserveNo = $("#searchReserveNo").val();
      const employeeNo = $("#searchEmployeeNo").val();
      const startDate = $("#startDate").val();
      const endDate = $("#endDate").val();
      const status = $("#status").val();

  const params = $.param({
  reserve_no: reserveNo,      // Changed key to match PHP $_GET param `reserve_no`
  employee_no: employeeNo,    // Changed key to match PHP $_GET param `employee_no`
  startDate: startDate,       // these two are OK
  endDate: endDate,
  status: status,
});


      window.location.href = "includes/PHPExcelReserved.php?" + params;
    });

    // Button event to trigger reservation load
    $("#searchButton").click(function () {
      loadReservations(); // Call the function when the button is clicked
    });

    function loadReservations() {
      const reserveNo = $("#searchReserveNo").val();
      const employeeNo = $("#searchEmployeeNo").val();
      const startDate = $("#startDate").val();
      const endDate = $("#endDate").val();
      const status = $("#status").val();

      $.ajax({
        url: "includes/queries/q_reserve.php",
        method: "POST",
        data: {
          reserveNo,
          employeeNo,
          startDate,
          endDate,
          status,
          action: "getReservations",
        },
        success: function (response) {
          const data = JSON.parse(response);
          console.log(data)
          const tableBody = $("#reservedTableBody");
          tableBody.empty();

          if (data.status === "success") {
            data.data.forEach((reservation) => {
              const badgeClass =
                {
                  Pending: "warning",
                  Ongoing: "info",
                  Completed: "success",
                  Canceled: "danger",
                }[reservation.status] || "secondary";

              const progressBtnClasses = {
                Reserved: "btn-warning",
                "For Claim": "btn-info",
                Closed: "btn-primary",
              };

              const progressBtnClass =
                progressBtnClasses[reservation.progress] || "btn-secondary";
              const isBtnDisabled = reservation.progress === "Closed";

              let row = `
              <tr>
                <td>${reservation.reserve_no}</td>
                <td>
                  ${reservation.employee_name}<br>
                  <small class="text-muted">${reservation.employee_no}</small>
                </td>
                <td>${reservation.reserved_date}</td>
                <td>${reservation.contact_no}</td>
                <td>${reservation.payment_type}</td>
                <td><span class="badge badge-${badgeClass}">${
                reservation.status
              }</span></td>
                <td>${reservation.instruction_for_claim || ""}</td>
                <td>${reservation.remarks || ""}</td>
                <td class="text-center">
                  <button class="btn btn-info btn-sm" data-toggle="collapse" data-target="#collapse${
                    reservation.reserve_no
                  }">
                    <i class="fa fa-eye"></i> View
                  </button>
                  <button class="btn-change-status btn ${progressBtnClass} btn-sm"
                    data-reserve="${reservation.reserve_no}"
                    data-current="${reservation.progress}"
                    data-empid="${reservation.employee_id}"
                    ${isBtnDisabled ? "disabled" : ""}>
                    <i class="fa fa-check"></i> ${reservation.progress}
                  </button>
                </td>
              </tr>
              <tr id="collapse${reservation.reserve_no}" class="collapse">
                <td colspan="9">
                  <table class="table table-sm table-bordered" style="background-color: #fff3e6; border-color: #f4c542;">
                    <thead>
                      <tr>

                        <th hidden>ID</th>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Category</th>
                      </tr>
                    </thead>
                    <tbody>`;

              reservation.items.forEach((item) => {
                row += `
                <tr>
                  <td hidden>${item.id}</td>
                  <td>${item.code}</td>
                  <td>${item.item_name}</td>
                  <td>${item.description}</td>
                  <td>${item.qty}</td>
                  <td>${item.price}</td>
                  <td>${item.category}</td>
                </tr>`;
              });

              row += `</tbody></table></td></tr>`;
              tableBody.append(row);
            });

            // 👉 After table rows are fully added, disable btn-change-status if user is "User"
            const user = JSON.parse(localStorage.getItem("user"));
            if (user.level === "User") {
              $(".btn-change-status").prop("disabled", true);
            }
          } else {
            tableBody.html(
              '<tr><td colspan="9" class="text-center">No reservations found.</td></tr>'
            );
          }
        },
        error: function () {
          alert("Error loading reservation data.");
        },
      });
    }

    // Attach event to search button
    $("#searchButton").click(function () {
      loadReservations(); // Load reservations when the button is clicked
    });

    // Load data on page load
    loadReservations();

    //   // Search filters change event
    //   $("#searchReserveNo, #searchEmployeeName, #searchDate, #searchStatus").on(
    //     "input change",
    //     function () {
    //       loadReservations();
    //     }
    //   );

    // Handle search button click
    $("#searchButton").click(function () {
      loadReservations();
    });

    $("#refreshBtn").click(function () {
      // Clear all search fields
      $("#searchReserveNo").val("");
      $("#startDate").val("");
      $("#endDate").val("");
      $("#status").val("");

      if (user.level === "Admin") {
        // Clear employee no field and enable it
        $("#searchEmployeeNo").val("").prop("disabled", false);
        localStorage.removeItem("EmployeeIDNo"); // Optional: remove if admin
        console.log("Admin mode: Employee ID cleared.");
      } else {
        // Set employee no from user object and disable the field
        $("#searchEmployeeNo").val(user.employee_no).prop("disabled", true);
      }

      // Refresh the reservation list
      loadReservations();
    });
  }
});
