<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

/**
 * UserModel - يدير جميع العمليات المتعلقة بجدول users
 */
final class UserModel extends BaseModel
{
    /**
     * Find user by email (used in login)
     */
    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            's',
            [$email]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE id = ? LIMIT 1',
            'i',
            [$id]
        );
    }

    /**
     * Get all users with pagination and optional role filter
     */
    public function getAllPaginated(int $page = 1, int $perPage = ITEMS_PER_PAGE, string $role = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $sql = 'SELECT * FROM users';
        $types = '';
        $params = [];

        if ($role !== '') {
            $sql .= ' WHERE role = ?';
            $types .= 's';
            $params[] = $role;
        }

        $sql .= ' ORDER BY created_at DESC LIMIT ? OFFSET ?';
        $types .= 'ii';
        $params[] = $perPage;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    /**
     * Get all users without pagination (for dropdowns etc.)
     */
    public function getAll(string $role = ''): array
    {
        $sql = 'SELECT * FROM users';
        $types = '';
        $params = [];

        if ($role !== '') {
            $sql .= ' WHERE role = ?';
            $types = 's';
            $params[] = $role;
        }

        $sql .= ' ORDER BY name ASC';

        return $this->fetchAll($sql, $types, $params);
    }

    public function countAll(string $role = ''): int
    {
        $sql = 'SELECT COUNT(*) as cnt FROM users';
        $types = '';
        $params = [];

        if ($role !== '') {
            $sql .= ' WHERE role = ?';
            $types = 's';
            $params[] = $role;
        }

        $row = $this->fetchOne($sql, $types, $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function getAllPatients(): array
    {
        return $this->fetchAll('SELECT * FROM users WHERE role = "patient" ORDER BY name ASC');
    }

    public function getAllDoctors(): array
    {
        return $this->fetchAll(
            'SELECT u.id, u.name, u.email FROM users u 
             JOIN doctors d ON u.id = d.user_id 
             ORDER BY u.name ASC'
        );
    }

    public function toggleActive(int $id): bool
    {
        $currentStatus = (int)($this->fetchValue('SELECT is_active FROM users WHERE id = ?', 'i', [$id]) ?? 0);
        $newStatus = 1 - $currentStatus;

        return (bool)$this->execute(
            'UPDATE users SET is_active = ? WHERE id = ?',
            'ii',
            [$newStatus, $id]
        );
    }

    /**
     * Create new user (حماية من التشفير المزدوج)
     */
    public function create(string $name, string $password, string $email, string $role, ?string $phone = null, ?string $avatar = null): int
    {
        $role = in_array($role, ['admin', 'doctor', 'patient'], true) ? $role : 'patient';
        
        // ذكي: التحقق مما إذا كانت كلمة المرور ممررة كـ Hash جاهز (تبدأ بـ $2y$) أم نص عادي يحتاج تشفير
        $hash = (str_starts_with($password, '$2y$')) ? $password : password_hash($password, PASSWORD_DEFAULT);

        return $this->insert(
            'INSERT INTO users (name, password, email, role, phone, avatar) 
             VALUES (?,?,?,?,?,?)',
            'ssssss',
            [$name, $hash, $email, $role, $phone, $avatar]
        );
    }

    public function update(int $id, string $name, string $email, string $role, ?string $phone = null, ?string $avatar = null): bool
    {
        $role = in_array($role, ['admin', 'doctor', 'patient'], true) ? $role : 'patient';

        return (bool)$this->execute(
            'UPDATE users SET name=?, email=?, role=?, phone=?, avatar=? WHERE id=?',
            'sssssi',
            [$name, $email, $role, $phone, $avatar, $id]
        );
    }

    public function updatePassword(int $id, string $newHash): bool
    {
        return (bool)$this->execute(
            'UPDATE users SET password=? WHERE id=?',
            'si',
            [$newHash, $id]
        );
    }

    public function delete(int $id): bool
    {
        return (bool)$this->execute('DELETE FROM users WHERE id=?', 'i', [$id]);
    }

    // ====================== Stats Helpers ======================
    public function countPatients(): int
    {
        return $this->countAll('patient');
    }

    public function countDoctors(): int
    {
        return $this->countAll('doctor');
    }

    public function countAdmins(): int
    {
        return $this->countAll('admin');
    }

    public function countActiveUsers(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) as cnt FROM users WHERE is_active = 1');
        return (int)($row['cnt'] ?? 0);
    }
}

class_alias(UserModel::class, 'User');