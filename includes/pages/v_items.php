<div class="col-md-12 col-sm-12">
    <h1>Item Maintenance</h1>
    <div class="goods-page">
        <div class="goods-data clearfix">
            <div class="row margin-bottom-20">
                <div class="col-md-6 col-sm-6">
                    <button id="item_refresh" class="btn btn-gold" type="button">
                        <i class="fa fa-refresh"></i> Refresh List
                    </button>
                </div>
                <div class="col-md-6 col-sm-6 text-right">
                    <!-- Bulk Upload Button -->
                    <button class="btn btn-blue" type="button" data-toggle="modal" data-target="#bulk-upload-modal">
                        <i class="fa fa-upload"></i> Bulk Upload
                    </button>

                    <!-- Add New Item Button -->
                    <button class="btn btn-red" type="button" id="open-add-item-modal">
                        <i class="fa fa-plus"></i> Add New Item
                    </button>

                </div>
            </div>
            <div class="table-wrapper-responsive">
                <table id="itemTable" class="table table-bordered table-hover" summary="Item Maintenance">
                    <thead>
                        <tr>
                            <th class="goods-page-image">Image</th>
                            <th class="goods-page-item">Item Code</th>
                            <th class="goods-page-item">Item Name</th>
                            <th class="goods-page-description">Description</th>
                            <th class="goods-page-quantity">Stock Qty</th>
                            <th class="goods-page-quantity">Unit</th>
                            <th class="goods-page-price">Original Price</th>
                            <th class="goods-page-srp">Selling Price</th>
                            <th class="goods-page-category">Category</th>
                            <th class="goods-page-action">Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemTableBody">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- BEGIN Add New Item Modal -->
<div id="add-item-pop-up" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Red Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Add New Item</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- Image Upload Section -->
                <div class="form-group">
                    <label for="item-image-upload" class="control-label">Item Image:</label>
                    <input type="file" id="item-image-upload" accept="image/*" class="form-control">

                    <br>
                    <img id="preview-image" src="includes/images/noimg.jpg" alt="Preview Image" class="img-fluid">
                </div>
                <!-- Hidden ID input -->
                <input type="hidden" id="item-id">

                <!-- Item Code -->
                <div class="form-group">
                    <label for="item-code" class="control-label">Item Code:<span class="text-danger">*</span></label>
                    <input type="text" id="item-code" class="form-control" placeholder="Enter item code" required>
                </div>

                <!-- Item Details -->
                <div class="form-group">
                    <label for="item-name" class="control-label">Item Name:<span class="text-danger">*</span></label>
                    <input type="text" id="item-name" class="form-control" placeholder="Enter item name" required>
                </div>
                <div class="form-group">
                    <label for="item-description" class="control-label">Description:<span class="text-danger">*</span></label>
                    <textarea id="item-description" class="form-control" placeholder="Enter item description" required></textarea>
                </div>
           <div class="form-group">
    <label for="item-category" class="control-label">Category:<span class="text-danger">*</span></label>
    <input type="text" id="item-category" class="form-control" placeholder="Enter item category" required>
</div>

        <div class="form-group">
    <label for="item-uom" class="control-label">Unit of Measurement (UOM):<span class="text-danger">*</span></label>
    <input type="text" id="item-uom" class="form-control" placeholder="Enter UOM (e.g., pcs, kg, pack)" required>
</div>

                <div class="form-group">
                    <label for="item-price" class="control-label">Price:<span class="text-danger">*</span></label>
                    <input type="number" id="item-price" class="form-control" placeholder="Enter item price" required>
                </div>
                <div class="form-group">
                    <label for="item-srp" class="control-label">SPR:<span class="text-danger">*</span></label>
                    <input type="number" id="item-srp" class="form-control" placeholder="Enter item SPR" required>
                </div>
            </div>

            <!-- Red & Gold Buttons -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save-item-btn">Save Item</button>
            </div>
        </div>
    </div>
</div>
<!-- END Add New Item Modal -->



<!-- Bulk Upload Modal -->
<div id="bulk-upload-modal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Bulk Upload</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form id="bulk-upload-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="upload-type">Upload Type</label>
                        <select id="upload-type" name="upload_type" class="form-control" required>
                            <option value="" disabled selected>Select Upload Type</option>
                            <option value="item">Item</option>
                            <option value="stock">Stock</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bulk-file">Choose CSV File</label>
                        <input type="file" name="bulk_file" id="bulk-file" class="form-control" accept=".csv" required>
                    </div>
                    <div class="form-group">
                    <label>Download Template</label>

                        <div class="dropdown">
                            <a class="dropdown-toggle form-control text-left" data-toggle="dropdown" href="javascript:;" id="template-dropdown">
                                Choose Template
                            </a>
                            <ul class="dropdown-menu w-100">
                                <li><a class="dropdown-item download-template" data-template="item">Item Template</a></li>
                                <li><a class="dropdown-item download-template" data-template="stock">Stock Template</a></li>
                            </ul>
                        </div>
                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success" id="upload-btn" disabled>Upload</button>
            </div>
        </div>
    </div>
</div>

<!-- Image preview and crop modal -->
<div id="crop-modal" class="modal" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Image</h5>
            </div>
            <div class="modal-body">
                <div>
                    <img id="image-to-crop" style="max-width: 100%;" />
                </div>
            </div>
            <div class="modal-footer">
                <button id="crop-confirm" class="btn btn-primary">Crop & Save</button>
            </div>
        </div>
    </div>
</div>



<!-- BEGIN Add Stock Modal -->
<div id="add-stock-pop-up" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addStockModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Red Header -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="addStockModalLabel">Add Stock</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="addStockForm">
                    <!-- Hidden Item ID -->
                    <input type="hidden" name="item_id" id="stockItemId">

                    <!-- Quantity Field -->
                    <div class="form-group">
                        <label for="stockQuantity" class="control-label">Quantity:<span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="quantity" id="stockQuantity" placeholder="Enter quantity to add" required min="1">
                    </div>
                </form>
            </div>

            <!-- Footer Buttons -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger" id="submitStockBtn" form="addStockForm">Add Stock</button>
            </div>
        </div>
    </div>
</div>
<!-- END Add Stock Modal -->