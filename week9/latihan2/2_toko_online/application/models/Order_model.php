<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {
    public function createOrder($customer, $phone, $address, $cart_items, $total) {
        $this->db->trans_start();
        $this->db->insert('orders', [
            'customer_name' => $customer,
            'phone'         => $phone,
            'address'       => $address,
            'total_price'   => $total
        ]);
        $order_id = $this->db->insert_id();

        foreach ($cart_items as $item) {
            $this->db->insert('order_items', [
                'order_id'   => $order_id,
                'product_id' => $item['id'],
                'qty'        => $item['qty'],
                'price'      => $item['price']
            ]);
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $order_id : false;
    }

    public function getAllOrders() {
        return $this->db->order_by('order_date', 'DESC')->get('orders')->result();
    }

    public function getOrderItems($order_id) {
        $this->db->select('order_items.*, products.name');
        $this->db->from('order_items');
        $this->db->join('products', 'products.product_id = order_items.product_id');
        $this->db->where('order_items.order_id', $order_id);
        return $this->db->get()->result();
    }

    public function updateStatus($order_id, $status) {
        return $this->db->update('orders', ['status' => $status], ['order_id' => $order_id]);
    }
}
