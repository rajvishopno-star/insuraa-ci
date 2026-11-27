<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Binance Configuration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Binance Trading Configuration</h2>
        <form method="POST" action="<?= site_url('binance/update_config') ?>" class="mt-4">
            <div class="mb-3">
                <label for="max_trades" class="form-label">Max Trades</label>
                <input type="number" class="form-control" name="max_trades" id="max_trades" value="<?= $config->max_trades ?>" required>
            </div>
            <div class="mb-3">
                <label for="max_profit" class="form-label">Max Profit</label>
                <input type="number" step="0.01" class="form-control" name="max_profit" id="max_profit" value="<?= $config->max_profit ?>" required>
            </div>
            <div class="mb-3">
                <label for="max_loss" class="form-label">Max Loss</label>
                <input type="number" step="0.01" class="form-control" name="max_loss" id="max_loss" value="<?= $config->max_loss ?>" required>
            </div>
            <div class="mb-3">
                <label for="target_profit" class="form-label">Target Profit</label>
                <input type="number" step="0.01" class="form-control" name="target_profit" id="target_profit" value="<?= $config->target_profit ?>" required>
            </div>
            <div class="mb-3">
                <label for="target_loss" class="form-label">Target Loss</label>
                <input type="number" step="0.01" class="form-control" name="target_loss" id="target_loss" value="<?= $config->target_loss ?>" required>
            </div>
            <div class="mb-3">
                <label for="symbol" class="form-label">Symbol</label>
                <input type="text" class="form-control" name="symbol" id="symbol" value="<?= $config->symbol ?>" required>
            </div>
            <div class="mb-3">
                <label for="usdt_balance" class="form-label">USDT Balance</label>
                <input type="number" step="0.01" class="form-control" name="usdt_balance" id="usdt_balance" value="<?= $config->usdt_balance ?>" required>
            </div>
            <div class="mb-3">
                <label for="fee_percent" class="form-label">Fee Percentage</label>
                <input type="number" step="0.0001" class="form-control" name="fee_percent" id="fee_percent" value="<?= $config->fee_percent ?>" required>
            </div>
            <div class="mb-3">
                <label for="leverage" class="form-label">Leverage</label>
                <input type="number" class="form-control" name="leverage" id="leverage" value="<?= $config->leverage ?>" required>
            </div>
            <div class="mb-3">
                <label for="threshold" class="form-label">Threshold</label>
                <input type="number" step="0.01" class="form-control" name="threshold" id="threshold" value="<?= $config->threshold ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Configuration</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
