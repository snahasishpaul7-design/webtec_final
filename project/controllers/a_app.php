<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../models/a_model.php';
require_once __DIR__ . '/../models/session.php';
require_once __DIR__ . '/../models/cookies.php';
require_once __DIR__ . '/../models/a_delivery.php';

class PharmacyController
{
    private const AUTH_PAGES = ['login', 'register', 'forgot'];
    private const PAGES = ['overview', 'staff', 'customers', 'delivery', 'security'];
    private const ROLES = ['Salesperson', 'Pharmacist'];
    private $user = false;
    private $accounts;
    private $pharmacy;
    private $delivery;
    private $cookies;

    public function __construct(Account $accounts, Pharmacy $pharmacy, AdminDelivery $delivery, RememberCookies $cookies)
    {
        $this->accounts = $accounts;
        $this->pharmacy = $pharmacy;
        $this->delivery = $delivery;
        $this->cookies = $cookies;
    }


    public function run(string $method, array $query, array $post): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->user = $this->accounts->find((int) $_SESSION['user_id']);
            if (!UserSession::valid($this->user)) {
                UserSession::clear();
                $_SESSION['token'] = bin2hex(random_bytes(32));
                $this->cookies->forget();
                $this->user = false;
            }
        }

        if (!$this->user && !isset($_SESSION['user_id'])) {
            $restored = $this->cookies->restore($this->accounts);
            if ($restored) {
                UserSession::signIn($restored);
                $this->user = $restored;
            }
        }
        if ($this->user && $this->user['role'] === 'salesperson') {
            header('Location: salesperson/', true, 303);
            exit;
        }
        if ($this->user && $this->user['role'] === 'delivery') {
            header('Location: d_rider.php', true, 303);
            exit;
        }
        $page = Form::text($query, 'page');
        $pages = $this->user ? self::PAGES : self::AUTH_PAGES;
        if (!in_array($page, $pages, true)) {
            $page = $pages[0];
        }


        if ($method === 'GET') {
            $this->render($page, $query);
            return;
        }

        if ($method !== 'POST') {
            header('Allow: GET, POST');
            http_response_code(405);
            return;
        }

        $action = Form::text($post, 'action');
        $ajaxLogin = $action === 'login' && ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json';
        if (!hash_equals((string) ($_SESSION['token'] ?? ''), Form::text($post, 'token'))) {
            if ($ajaxLogin) {
                $this->json(['errors' => ['form' => 'This form expired. Refresh the page and try again.']], 403);
                return;
            }
            http_response_code(403);
            $message = 'This form expired. Return to MediCare and try again.';
            $errorMessage = $message;
            require __DIR__ . '/../views/a_view.php';
            return;
        }

        $form = new Form($post);
        if (!$this->user && in_array($action, self::AUTH_PAGES, true)) {
            $this->submitAuth($action, $form, $post, $ajaxLogin);
            if ($ajaxLogin) {
                if ($form->errors) {
                    $this->json(['errors' => $form->errors], 422);
                } else {
                    $location = 'a_app.php?page=overview';
                    if ($this->user && $this->user['role'] === 'delivery') {
                        $location = 'd_rider.php';
                    } elseif ($this->user && $this->user['role'] === 'salesperson') {
                        $location = 'salesperson/';
                    }
                    $this->json(['redirect' => $location]);
                }
                return;
            }
            $page = $action;
        } elseif ($this->user) {
            if ($ajaxLogin) {
                $this->json(['redirect' => 'a_app.php?page=overview']);
                return;
            }
            $page = $this->submitWorkspace($action, $form, $post, $query);
        } else {
            $this->redirect('login');
        }
        http_response_code(422);
        $this->render($page, $query, $form);
    }


    private function submitWorkspace(string $action, Form $form, array $post, array &$query): string
    {
        switch ($action) {
            case 'logout':
                $this->cookies->forget();
                UserSession::clear();
                $_SESSION['token'] = bin2hex(random_bytes(32));
                $this->redirect('login');

            case 'staff-save':
            case 'staff-delete':
                $this->submitStaff($action, $form, $post, $query);
                return 'staff';

            case 'delivery-save':
            case 'delivery-delete':
            case 'delivery-confirm':
                $this->submitDelivery($action, $form, $post, $query);
                return 'delivery';

            case 'profile':
            case 'password':
                $query['tab'] = $action;
                $this->submitSettings($action, $form);
                return 'security';

            default:
                $this->redirect('overview');
        }
    }


    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_THROW_ON_ERROR);
    }

    private function redirect(string $page, string $message = '', array $query = []): void
    {
        if ($message !== '') {
            $_SESSION['message'] = $message;
        }
        header('Location: a_app.php?' . http_build_query(['page' => $page] + $query), true, 303);
        exit;
    }

    private function id(array $input, string $key): int
    {
        return (int) filter_var(Form::text($input, $key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }

    private function render(string $page, array $query, ?Form $form = null): void
    {
        $user = $this->user;
        $token = $_SESSION['token'];
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);
        $values = $form->values ?? [];
        $errors = $form->errors ?? [];
        if ($user) {
            $counts = $this->pharmacy->counts();
            $firstName = explode(' ', $user['name'])[0];
        }

        if ($page === 'staff') {
            $role = Form::text($query, 'role');
            $staff = $this->pharmacy->staff(in_array($role, self::ROLES, true) ? $role : '');
            $editing = $this->pharmacy->staffMember($this->id($query, 'edit'));
            $staffValues = $values + ($editing ?: []);
        } elseif ($page === 'customers') {
            preg_match('/^.{0,100}/us', Form::text($query, 'q'), $searchText);
            $search = $searchText[0] ?? '';
            $customers = $this->pharmacy->customers($search);
            $pagination = $this->paginate($customers, $query);
            $customers = $pagination[0];
            $tablePage = $pagination[1];
            $tablePages = $pagination[2];
        } elseif ($page === 'delivery') {
            $orders = $this->delivery->all();
            $deliveryEdit = $this->delivery->find($this->id($query, 'edit'));
            $deliveryOrder = $this->delivery->find($this->id($query, 'order'));
            $deliveryValues = $values + ($deliveryEdit ?: []);
        } elseif ($page === 'security') {
            $tab = Form::text($query, 'tab');
            $tab = in_array($tab, ['password', 'profile', 'sessions'], true) ? $tab : 'password';
            $profile = $values + $user;
        }

        require __DIR__ . '/../views/a_view.php';
    }

    private function paginate(array $rows, array $query): array
    {
        $pages = max(1, (int) ceil(count($rows) / 5));
        $page = min($pages, max(1, $this->id($query, 'list')));
        return [array_slice($rows, ($page - 1) * 5, 5), $page, $pages];
    }

    private function submitAuth(string $action, Form $form, array $post, bool $ajaxLogin): void
    {
        if ($action === 'forgot') {
            $email = $form->email();
            if (!$form->errors) {
                $this->accounts->requestRecovery($email);
                $this->redirect('login', 'Recovery request recorded if the address matches a local account.');
            }
            return;
        }

        $username = $form->username();
        $password = $form->password('password', $action === 'register');
        if ($action === 'register') {
            $name = $form->name();
            $email = $form->email();
            $form->values['terms'] = Form::text($post, 'terms');
            if ($form->values['terms'] !== '1') {
                $form->errors['terms'] = 'Accept the terms to continue.';
            }
            if ($form->errors) {
                return;
            }
            try {
                $id = $this->accounts->create($name, $email, $username, $password);
                $this->signIn($this->accounts->find($id), false);
                $this->redirect('overview', 'Account created. Welcome to MediCare!');
            } catch (PDOException $exception) {
                if ((string) $exception->getCode() !== '23000') {
                    throw $exception;
                }
                $form->errors['username'] = 'That username or email is already in use.';
            }
            return;
        }

        $form->values['remember'] = Form::text($post, 'remember');
        if (!$form->errors) {
            $account = $this->accounts->authenticate($username, $password);
            if ($account) {
                $this->signIn($account, $form->values['remember'] === '1');
                if (!$ajaxLogin) {
                    if ($account['role'] === 'delivery') {
                        header('Location: d_rider.php', true, 303);
                        exit;
                    }
                    if ($account['role'] === 'salesperson') {
                        header('Location: salesperson/', true, 303);
                        exit;
                    }
                    $this->redirect('overview');
                }
                return;
            }
            $form->errors['password'] = 'Username or password is incorrect.';
        }
    }

    private function signIn(array $account, bool $remember): void
    {
        UserSession::signIn($account);
        $this->user = $account;
        if ($remember) {
            $this->cookies->issue((int) $account['id']);
        } else {
            $this->cookies->forget();
        }
    }

    private function submitStaff(string $action, Form $form, array $post, array &$query): void
    {
        $id = $this->id($post, 'id');
        if ($action === 'staff-delete') {
            $message = $this->pharmacy->deleteStaff($id) ? 'Invitation removed.' : 'Only an existing invitation can be removed.';
            $this->redirect('staff', $message);
        }

        if (Form::text($post, 'id') !== '' && (!$id || !$this->pharmacy->staffMember($id))) {
            $this->redirect('staff', 'This staff record no longer exists.');
        }
        if ($id) {
            $query['edit'] = (string) $id;
        }
        $form->name();
        $form->choice('role', self::ROLES);
        $form->field('branch', 'a branch', 100);
        $form->mobile();
        $form->email();
        if (!$form->errors) {
            try {
                $this->pharmacy->saveStaff($id, $form->values);
                $this->redirect('staff', $id ? 'Staff details saved.' : 'Staff invitation recorded.');
            } catch (PDOException $exception) {
                if ((string) $exception->getCode() !== '23000') {
                    throw $exception;
                }
                $form->errors['email'] = 'That email is already used by a staff member.';
            }
        }
    }

    private function submitDelivery(string $action, Form $form, array $post, array &$query): void
    {
        $id = $this->id($post, 'id');
        if ($action === 'delivery-delete') {
            $this->redirect('delivery', $this->delivery->delete($id) ? 'Order deleted.' : 'Order not found.');
        }
        if ($action === 'delivery-confirm') {
            $error = $this->delivery->confirm($id, Form::text($post, 'otp'));
            if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
                $this->json($error ? ['errors' => ['otp' => $error]] : ['redirect' => 'a_app.php?page=delivery&order=' . $id], $error ? 422 : 200);
                exit;
            }
            $this->redirect('delivery', $error ?: 'Delivery confirmed.', ['order' => $id]);
        }
        if (Form::text($post, 'id') !== '' && (!$id || !$this->delivery->find($id))) {
            $this->redirect('delivery', 'Order not found.');
        }
        if ($id) {
            $query['edit'] = (string) $id;
        }
        $form->field('order_code', 'an order code', 20, '/^[A-Za-z0-9_-]+$/D');
        $form->field('customer_name', 'a customer name', 100);
        $form->field('address', 'an address', 200);
        $form->mobile('phone');
        $form->field('items', 'item details', 100);
        $otp = Form::text($post, 'otp');
        if ((!$id || $otp !== '') && !preg_match('/^[0-9]{4}$/D', $otp)) {
            $form->errors['otp'] = 'Enter exactly four digits.';
        }
        if (!$form->errors) {
            try {
                $this->delivery->save($id, $form->values, $otp);
                $this->redirect('delivery', $id ? 'Order updated.' : 'Order created.');
            } catch (PDOException $error) {
                if ((string) $error->getCode() !== '23000') {
                    throw $error;
                }
                $form->errors['order_code'] = 'This order code already exists.';
            }
        }
    }

    private function submitSettings(string $action, Form $form): void
    {
        if ($action === 'profile') {
            $name = $form->name();
            $email = $form->email();
            $username = $form->username();
            if (!$form->errors) {
                try {
                    $this->accounts->updateProfile((int) $this->user['id'], $name, $email, $username);
                    $this->redirect('security', 'Profile details saved.', ['tab' => 'profile']);
                } catch (PDOException $exception) {
                    if ((string) $exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $form->errors['username'] = 'That username or email is already in use.';
                }
            }
            return;
        }

        $current = $form->password('current');
        $password = $form->password('password', true);
        $confirm = $form->password('confirm');
        if (!password_verify($current, $this->user['password_hash'])) {
            $form->errors['current'] = 'Current password is incorrect.';
        }
        if ($password !== $confirm) {
            $form->errors['confirm'] = 'The new passwords do not match.';
        }
        if (!$form->errors) {
            $updated = $this->accounts->updatePassword($this->user, $password);
            if ($updated) {
                $this->cookies->revokeAll((int) $this->user['id']);
                $this->signIn($this->accounts->find((int) $this->user['id']), false);
            }
            $this->redirect('security', $updated ? 'Password updated.' : 'Password changed in another request. Sign in again.');
        }
    }
}


UserSession::start();
try {
    $db = Database::connect();
    $controller = new PharmacyController(new Account($db), new Pharmacy($db), new AdminDelivery($db), new RememberCookies($db));
    $controller->run($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    $message = 'Database unavailable. Check that MySQL is running and the project SQL file is imported.';
    $errorMessage = $message;
    require __DIR__ . '/../views/a_view.php';
}
