<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Binance Futures Trade Report</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #f9f9f9; }
        .container { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container-fluid">

        <!-- Date Filter Form -->
        <form method="get" action="<?= site_url('binance/btc_futures_table') ?>" class="mt-3 mb-3">
            <div class="row">
                <div class="col-md-2">
                    <input type="date" class="form-control" name="filter_date" id="filter_date" value="<?= isset($filter_date) ? $filter_date : '' ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
              
              	<a href="<?php echo base_url('binance/show_config');?>" class="btn btn-danger" style="width: 140px;position: absolute;right: 15px;">Config</a>
            </div>
        </form>

        <!-- Table to Display Trade Records -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Buy Time</th>
                    <th>Buy Price</th>
                    <th>Sell Time</th>
                    <th>Sell Price</th>
                    <th>Quantity</th>
                    <th>P&L (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($trades)): ?>
                    <tr><td colspan="7">No trades available for the selected date.</td></tr>
                <?php else: ?>
                    <?php $i = 1; ?>
                    <?php foreach ($trades as $trade): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $trade->buy_time ?></td>
                            <td><?= $trade->buy_price ?></td>
                            <td><?= $trade->sell_time ?></td>
                            <td><?= $trade->sell_price ?></td>
                            <td><?= $trade->quantity ?></td>
                            <td style="color:<?= $trade->inr_profit >= 0 ? 'green' : 'red' ?>;"><?= '₹' . number_format($trade->inr_profit, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and Popper.js (Optional for additional features) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
