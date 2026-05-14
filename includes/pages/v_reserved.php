<div class="col-md-12 col-sm-12">
    <h1>Reserved List</h1>
    <div class="goods-page">
        <div class="goods-data clearfix">
            <div class="row margin-bottom-20">
                <div class="col-md-6 col-sm-6">
                    <button class="btn btn-danger" type="button" id="refreshBtn">
                        <i class="fa fa-refresh"></i> Refresh List
                    </button>
                </div>
                <div class="col-md-6 col-sm-6 text-right">
                    <button class="btn btn-success" type="button" id="exportExcelBtn">
                        <i class="fa fa-file-excel-o"></i> Export to Excel
                    </button>
                </div>

            </div>

            <!-- Search Filters -->
            <div class="row margin-bottom-20">
                <div class="col-md-2 col-sm-6">
                    <input type="text" id="searchReserveNo" class="form-control" placeholder="Reserve No">
                </div>
                <div class="col-md-2 col-sm-6">
                    <input type="text" id="searchEmployeeNo" class="form-control" placeholder="Employee ID No">
                </div>
                <div class="col-md-2 col-sm-6">
                    <input type="date" id="startDate" class="form-control" placeholder="Start Date">
                </div>
                <div class="col-md-2 col-sm-6">
                    <input type="date" id="endDate" class="form-control" placeholder="End Date">
                </div>
                <div class="col-md-2 col-sm-6">
                    <select id="status" class="form-control">
                        <option value="">All Progress</option>
                        <option value="Reserved">Reserved</option>
                        <option value="For Claim">For Claim</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-6">
                    <button id="searchButton" class="btn btn-primary btn-block">Search</button>
                </div>
            </div>



            <div class="table-wrapper-responsive">
                <table class="table table-bordered table-hover" summary="Reserved List">
                    <thead class="thead-light">
                        <tr>
                            <th class="goods-page-item">Reserve No</th>
                            <th class="goods-page-item">Employee Name</th>
                            <th class="goods-page-description">Date Reserved</th>
                            <th class="goods-page-quantity">Contact</th>
                            <th class="goods-page-price">Mode of Payment</th>
                            <th class="goods-page-status">Status</th>
                            <th class="goods-page-status">Instruction for Claim</th>
                            <th class="goods-page-status">Remarks</th>
                            <th class="goods-page-action">Action</th>
                        </tr>
                    </thead>
                    <tbody id="reservedTableBody">
                        <!-- Dynamic content will be loaded here via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>