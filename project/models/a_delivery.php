<?php

class AdminDelivery
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

     
    public function all(): array
    {
        return $this->db->query('SELECT id, order_code, customer_name, address, phone, items, status FROM delivery_orders ORDER BY id DESC')->fetchAll();
    }

     
    public function find(int $id)
    {
        $query = $this->db->prepare('SELECT id, order_code, customer_name, address, phone, items, status FROM delivery_orders WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

     
    public function confirm(int $id, string $otp): string
    {
        if (!preg_match('/^[0-9]{4}$/D', $otp)) {
            return 'Enter exactly four digits.';
        }
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare('SELECT otp_hash, status, attempts, locked_until FROM delivery_orders WHERE id = ? FOR UPDATE');
            $query->execute([$id]);
            $order = $query->fetch();
            if (!$order || $order['status'] !== 'Shipping') {
                $message = 'Order not found or already delivered.';
            } elseif ((int) $order['locked_until'] > time()) {
                $message = 'Too many attempts. Try again in 15 minutes.';
            } elseif (!password_verify($otp, $order['otp_hash'])) {
                $attempts = (int) $order['locked_until'] > 0 ? 1 : (int) $order['attempts'] + 1;
                $query = $this->db->prepare('UPDATE delivery_orders SET attempts = ?, locked_until = ? WHERE id = ?');
                $query->execute([$attempts, $attempts >= 5 ? time() + 900 : 0, $id]);
                $message = $attempts >= 5 ? 'Too many attempts. Try again in 15 minutes.' : 'Incorrect OTP. Try again.';
            } else {
                $query = $this->db->prepare("UPDATE delivery_orders SET status = 'Delivered', attempts = 0, locked_until = 0 WHERE id = ?");
                $query->execute([$id]);
                $message = '';
            }
            $this->db->commit();
            return $message;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function save(int $id, array $data, string $otp): void
    {
        $fields = [$data['order_code'], $data['customer_name'], $data['address'], $data['phone'], $data['items']];
        if ($id === 0) {
            $query = $this->db->prepare('INSERT INTO delivery_orders (order_code, customer_name, address, phone, items, otp_hash) VALUES (?, ?, ?, ?, ?, ?)');
            $fields[] = password_hash($otp, PASSWORD_DEFAULT);
        } else {
            $sql = 'UPDATE delivery_orders SET order_code = ?, customer_name = ?, address = ?, phone = ?, items = ?';
            if ($otp !== '') {
                $sql .= ', otp_hash = ?, attempts = 0, locked_until = 0';
                $fields[] = password_hash($otp, PASSWORD_DEFAULT);
            }
            $query = $this->db->prepare($sql . ' WHERE id = ?');
            $fields[] = $id;
        }
        $query->execute($fields);
    }

     
    public function delete(int $id): bool
    {
        $query = $this->db->prepare('DELETE FROM delivery_orders WHERE id = ?');
        $query->execute([$id]);
        return $query->rowCount() === 1;
    }
}
