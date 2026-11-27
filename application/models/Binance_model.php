<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Binance_model extends CI_Model {

  	public function get_open_trade()
    {
        return $this->db->where('trade_type', 'BUY')
                        ->where('sell_time IS NULL', null, false)
                        ->order_by('id', 'desc')
                        ->limit(1)
                        ->get('binance_trades')
                        ->row();
    }

	public function get_all_trades() {
        $query = $this->db->order_by('created_at', 'desc')
                          ->get('binance_trades');
        return $query->result();
    }
  
  	public function get_trades_by_date($date) {
        // Query to get trades for the specific date
        $query = $this->db->select('*')
                          ->from('binance_trades')
                          ->where('DATE(created_at)', $date) // Ensure we are matching the date part
                          ->order_by('created_at', 'desc')
                          ->get();

        return $query->result();
    }
  
  	public function get_fixed_amount() {
        $query = $this->db->get('binance_fixed_amount');
        $result = $query->row();
        return $result ? $result->fixed_amount : 0;
    }

    // Function to get the total profit/loss for today
    public function get_today_profit_loss() {
        $today = date('Y-m-d');

        // Query to select the sum of profit/loss for today's date
        $query = $this->db->select_sum('inr_profit')
                          ->from('binance_trades')
                          ->where("DATE(created_at) = '$today'")
                          ->get();

        $result = $query->row();
		
        $sum = $result->inr_profit ? $result->inr_profit : 0;
		return $sum;
    }
  
  	public function update_fixed_amount($new_fixed_amount) {
      // Update the fixed_amount in the binance_fixed_amount table
      $this->db->update('binance_fixed_amount', [
        'fixed_amount' => $new_fixed_amount
      ], ['id' => 1]);  // Assuming there's only one record, so we update it by ID = 1
    }

    // Function to get the number of trades made today
    public function get_today_trades_count() {
        $today = date('Y-m-d'); // Get today's date
        $query = $this->db->from('binance_trades')
                          ->where('DATE(created_at)', $today)
                          ->count_all_results();
        return $query;
    }

    // Function to log the profit/loss for today
    public function log_daily_profit_loss($profit_loss) {
        // Update or insert today's profit/loss to track it
        $today = date('Y-m-d');
        $this->db->replace('binance_daily_profit_loss', [
            'date' => $today,
            'profit_loss' => $profit_loss
        ]);
    }

    // Fetch entry price from the database
    public function get_entry_price() {
        $query = $this->db->select('buy_price')
                          ->from('binance_trades')
                          ->where('trade_type', 'BUY')
                          ->order_by('created_at', 'desc')
                          ->limit(1)
                          ->get();
        $result = $query->row();
        return $result ? $result->buy_price : null;
    }

    public function update_trade($buy_price, $sell_time, $sell_price, $quantity, $inr_profit) {
      $this->db->set('sell_time', $sell_time);
      $this->db->set('sell_price', $sell_price);
      $this->db->set('quantity', $quantity);
      $this->db->set('inr_profit', $inr_profit);
      $this->db->where('buy_price', $buy_price);  // Assuming you are using the same buy price to match
      $this->db->update('binance_trades');
    }
  
  	public function log_trade($trade_type, $buy_time, $buy_price, $sell_time, $sell_price, $quantity, $inr_profit) {
        // Generate a unique trade_id (for example, use the current timestamp or auto-incremented id)
        $trade_id = time();  // Simple trade_id using timestamp, can be replaced with UUID or auto-increment logic.

        // Insert the trade record with the generated trade_id
        $this->db->insert('binance_trades', [
            'trade_type' => $trade_type,
            'buy_time' => $buy_time,
            'buy_price' => $buy_price,
            'sell_time' => $sell_time,
            'sell_price' => $sell_price,
            'quantity' => $quantity,
            'inr_profit' => $inr_profit,
            'created_at' => date('Y-m-d H:i:s'),
            'trade_id' => $trade_id,  // Save the unique trade_id
        ]);
    }
  
  	public function update_entry_price($trade_id, $entry_price) {
        // Update the trade with the given trade_id (find the correct trade to update)
        $this->db->set('buy_price', $entry_price);  // Update the buy price
        $this->db->where('trade_id', $trade_id);  // Use trade_id to identify the correct trade
        $this->db->update('binance_trades');
    }


}
