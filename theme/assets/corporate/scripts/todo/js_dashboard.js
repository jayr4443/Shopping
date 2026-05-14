if (page == "dashboard") {

    // Animate number counter
    function animateNumber(selector, endValue) {
        const $el = $(selector);
        $({ Counter: 0 }).animate({ Counter: endValue }, {
            duration: 800,
            easing: 'swing',
            step: function(now) {
                if (selector === "#total-sales") {
                    $el.text('₱' + Math.ceil(now).toLocaleString() + '.00');
                } else {
                    $el.text(Math.ceil(now));
                }
            }
        });
    }

    // Load Dashboard based on filter
    function loadDashboard(filterType) {
        $.ajax({
            url: "includes/queries/q_dashboard.php",
            type: "POST",
            data: { filter: filterType },
            dataType: "json",
            success: function(response) {
                // console.log(response)
                animateNumber('#total-reserved', response.reserved);
                animateNumber('#for-claim', response.forClaim);
                animateNumber('#closed', response.closed);
                animateNumber('#total-sales', response.sales);

                // Top Employees
                $('#top-employees').empty();
                $.each(response.topEmployees, function(i, emp) {
                    $('#top-employees').append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${emp.name}</td>
                            <td>${emp.count}</td>
                        </tr>
                    `);
                });

                // Top Items
                $('#top-items').empty();
                $.each(response.topItems, function(i, item) {
                    $('#top-items').append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${item.name}</td>
                            <td>${item.qty}</td>
                        </tr>
                    `);
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    }

    $(document).ready(function () {
        let selectedFilter = 'day'; // default filter
        loadDashboard(selectedFilter); // Initial load

        // Manual filter change
        $('#filter-type').on('change', function () {
            selectedFilter = $(this).val();
            loadDashboard(selectedFilter);
        });

        // Auto-refresh every 30 seconds
        setInterval(function () {
            loadDashboard(selectedFilter);
        }, 30000); // 30000ms = 30 seconds
    });
}
