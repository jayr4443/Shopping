<div class="container py-4">

    <!-- Page Title and Filter -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-danger">Reserved Monitoring Dashboard</h1>
        <select id="filter-type" class="form-select w-auto">
            <option value="day">Today</option>
            <option value="month">This Month</option>
            <option value="year">This Year</option>
        </select>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5>Total Reserved</h5>
                    <h2 id="total-reserved">0</h2>
                    <p class="small">Reservations made</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <h5>For Claim</h5>
                    <h2 id="for-claim">0</h2>
                    <p class="small">Awaiting pickup</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body text-center">
                    <h5>Closed</h5>
                    <h2 id="closed">0</h2>
                    <p class="small">Reservations completed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body text-center">
                    <h5>Total Sales</h5>
                    <h2 id="total-sales">₱0.00</h2>
                    <p class="small">Sales generated</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables -->
    <div class="row mt-5">
        <!-- Top 10 Employees -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-danger text-white d-flex justify-content-between">
                    <span>Top 10 Employees (Reserved)</span>
                    <i class="fa fa-users"></i>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-danger text-white">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Reservations</th>
                            </tr>
                        </thead>
                        <tbody id="top-employees">
                            <!-- Data dynamically inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top 10 Items -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-gold text-black d-flex justify-content-between">
                    <span>Top 10 Items (Reserved)</span>
                    <i class="fa fa-box"></i>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-gold text-black">
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Reserved Qty</th>
                            </tr>
                        </thead>
                        <tbody id="top-items">
                            <!-- Data dynamically inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>