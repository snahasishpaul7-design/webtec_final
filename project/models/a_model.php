<?php
declare(strict_types=1);

class Pharmacy
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function counts(): array
    {
        return $this->db->query(
            "SELECT
                (SELECT COUNT(*) FROM staff WHERE role = 'Salesperson' AND status = 'Active') AS salespeople,
                (SELECT COUNT(*) FROM staff WHERE role = 'Pharmacist' AND status = 'Active') AS pharmacists,
                (SELECT COUNT(*) FROM customers) AS customers"
        )->fetch();
    }

    public function staff(string $role): array
    {
        if ($role === '') {
            return $this->db->query('SELECT * FROM staff ORDER BY id DESC')->fetchAll();
        }
        $statement = $this->db->prepare('SELECT * FROM staff WHERE role = ? ORDER BY id DESC');
        $statement->execute([$role]);
        return $statement->fetchAll();
    }

    public function staffMember(int $id)
    {
        $statement = $this->db->prepare('SELECT * FROM staff WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch();
    }

    public function saveStaff(int $id, array $staff): void
    {
        $fields = [$staff['name'], $staff['role'], $staff['branch'], $staff['mobile'], $staff['email']];
        if ($id === 0) {
            $statement = $this->db->prepare('INSERT INTO staff (name, role, branch, mobile, email) VALUES (?, ?, ?, ?, ?)');
        } else {
            $statement = $this->db->prepare('UPDATE staff SET name = ?, role = ?, branch = ?, mobile = ?, email = ? WHERE id = ?');
            $fields[] = $id;
        }
        $statement->execute($fields);
    }

    public function deleteStaff(int $id): bool
    {
        $statement = $this->db->prepare("DELETE FROM staff WHERE id = ? AND status = 'Invited'");
        $statement->execute([$id]);
        return $statement->rowCount() === 1;
    }

    public function customers(string $search): array
    {
        $statement = $this->db->prepare(
            "SELECT * FROM customers
             WHERE name LIKE ? ESCAPE '!' OR mobile LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!'
             ORDER BY id"
        );
        $term = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $statement->execute([$term, $term, $term]);
        return $statement->fetchAll();
    }

}
