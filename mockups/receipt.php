<?php
/**
 * Accounts Page
 *
 * @author    James Montgomery
 * @copyright 2026
 * @version   1.0
 */

  /* Quick Paths */
  include_once (realpath(dirname(__FILE__, 2).'/php/path.php'));

  /* Start The Session */
  session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <?php include_once TEMPLATE_PATH . "/head.php"; ?>
  </head>
  <body class="h-100">
    <?php include_once TEMPLATE_PATH . "/header.php"; ?>

    <?php $active_page = 'receipt'; ?>
    <div class="d-flex vh-100 m-0" style="margin-top: 56px;">
      <?php include_once TEMPLATE_PATH . "/sidebar.php"; ?>

      <!-- main -->
      <main role="main" class="flex-grow-1 p-4">
        <h1>Receipt</h1>
        <p>Add your receipt to add to transactions</p>
        <div class="btn-group mb-4" role="group" aria-label="Transaction actions">
          <button type="button" class="btn btn-primary">Add Receipt</button>
        </div>


        <form action="add_receipt.php" method="POST" enctype="multipart/form-data">
          <div class="row g-4">

            <div class="col-lg-6">
              <div class="card h-100">
                <div class="card-body p-3">
                  <h5 class="card-title fw-normal"><i class="bi bi-shop me-2"></i>Details</h5>
                  <p class="card-text mb-3">Where and when you made the purchase</p>

                  <div class="mb-3">
                    <label for="merchant" class="form-label">Merchant <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="merchant" name="merchant"
                           list="merchant-list" placeholder="e.g. Walmart" maxlength="255" required>
                    <datalist id="merchant-list"></datalist>
                  </div>

                  <div class="mb-3">
                    <label for="receipt_date" class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="receipt_date" name="receipt_date"
                           value="<?= date('Y-m-d') ?>" required>
                  </div>

                  <div class="row g-3">
                    <div class="col-sm-6">
                      <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                      <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">Select</option>
                        <option value="1">Food</option>
                        <option value="2">Utilities</option>
                        <option value="3">Entertainment</option>
                        <option value="4">Transport</option>
                        <option value="5">Other</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <label for="payment_method" class="form-label">Payment Method</label>
                      <select class="form-select" id="payment_method" name="payment_method">
                        <option value="">Select</option>
                        <option value="cash">Cash</option>
                        <option value="debit">Debit Card</option>
                        <option value="credit">Credit Card</option>
                        <option value="other">Other</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="card h-100">
                <div class="card-body p-3">
                  <h5 class="card-title fw-normal"><i class="bi bi-cash-stack me-2"></i>Amount</h5>
                  <p class="card-text mb-3">Breakdown of what you paid</p>

                  <div class="row g-3">
                    <div class="col-sm-6">
                      <label for="subtotal" class="form-label">Subtotal</label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="subtotal" name="subtotal" step="0.01" min="0" placeholder="0.00">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <label for="tax" class="form-label">Tax</label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="tax" name="tax" step="0.01" min="0" placeholder="0.00">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <label for="tip" class="form-label">Tip</label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="tip" name="tip" step="0.01" min="0" placeholder="0.00">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <label for="total" class="form-label fw-bold">Total <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control fw-bold text-danger" id="total" name="total" step="0.01" min="0.01" placeholder="0.00" required>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-outline-secondary">Clear</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Receipt</button>
          </div>
        </form>

      </main>
    </div>

    <?php include_once TEMPLATE_PATH . "/footer.php"; ?>
  </body>
</html>
