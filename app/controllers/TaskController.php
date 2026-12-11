<?php
class TaskController
{
    private const TITLE_MAX_LENGTH = 255;
    private const FILTERS = ['all', 'active', 'done'];

    private Task $taskModel;

    public function __construct(Task $taskModel)
    {
        $this->taskModel = $taskModel;
    }
    public function index(): void
    {
        $filter = $this->currentFilter();

        $this->render('task_list', [
            'tasks'    => $this->taskModel->getAll($filter),
            'counts'   => $this->taskModel->countByState(),
            'filter'   => $filter,
            'editTask' => null,
        ]);
    }

    public function add(): void
    {
        $this->requirePostWithCsrf();

        $title = $this->cleanTitle($_POST['title'] ?? '');
        $error = $this->validateTitle($title);

        if ($error !== null) {
            $this->flash('error', $error);
        } else {
            $newId = $this->taskModel->add($title);
            $_SESSION['highlight'] = $newId; // mise en évidence de la nouvelle tâche
            $this->flash('success', 'Tâche ajoutée avec succès.');
        }

        $this->redirect();
    }

    public function edit(): void
    {
        $id   = $this->readId($_GET['id'] ?? null);
        $task = $id !== null ? $this->taskModel->getById($id) : null;

        if ($task === null) {
            $this->flash('error', 'Tâche introuvable.');
            $this->redirect();
        }

        $filter = $this->currentFilter();

        $this->render('task_list', [
            'tasks'    => $this->taskModel->getAll($filter),
            'counts'   => $this->taskModel->countByState(),
            'filter'   => $filter,
            'editTask' => $task,
        ]);
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();

        $id    = $this->readId($_POST['id'] ?? null);
        $title = $this->cleanTitle($_POST['title'] ?? '');

        if ($id === null || $this->taskModel->getById($id) === null) {
            $this->flash('error', 'Tâche introuvable.');
            $this->redirect();
        }

        $error = $this->validateTitle($title);
        if ($error !== null) {
            $this->flash('error', $error);
            $this->redirect('edit', ['id' => $id]); 
        }

        $this->taskModel->update($id, $title);
        $_SESSION['highlight'] = $id; 
        $this->flash('success', 'Tâche modifiée.');
        $this->redirect();
    }

    public function toggle(): void
    {
        $this->requirePostWithCsrf();

        $id = $this->readId($_POST['id'] ?? null);
        if ($id === null || $this->taskModel->getById($id) === null) {
            $this->flash('error', 'Tâche introuvable.');
        } else {
            $this->taskModel->toggleDone($id);
            $this->flash('success', 'État de la tâche mis à jour.');
        }

        $this->redirect();
    }
    public function delete(): void
    {
        $this->requirePostWithCsrf();

        $id = $this->readId($_POST['id'] ?? null);
        if ($id === null || $this->taskModel->getById($id) === null) {
            $this->flash('error', 'Tâche introuvable.');
        } else {
            $this->taskModel->delete($id);
            $this->flash('success', 'Tâche supprimée.');
        }

        $this->redirect();
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->render('404', [
            'tasks' => [], 'counts' => [], 'filter' => 'all', 'editTask' => null,
        ]);
    }
    private function cleanTitle($value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    private function validateTitle(string $title): ?string
    {
        if ($title === '') {
            return 'Le titre ne peut pas être vide.';
        }
        if (mb_strlen($title, 'UTF-8') > self::TITLE_MAX_LENGTH) {
            return 'Le titre ne doit pas dépasser ' . self::TITLE_MAX_LENGTH . ' caractères.';
        }
        return null;
    }

    private function readId($value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }

    private function currentFilter(): string
    {
        $filter = $_GET['filter'] ?? 'all';
        return in_array($filter, self::FILTERS, true) ? $filter : 'all';
    }

    private function requirePostWithCsrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('405 - Méthode non autorisée.');
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('403 - Jeton CSRF invalide.');
        }
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    private function redirect(string $action = 'index', array $params = []): void
    {
        $filter = $_POST['filter'] ?? $_GET['filter'] ?? 'all';
        if (in_array($filter, self::FILTERS, true) && $filter !== 'all') {
            $params['filter'] = $filter;
        }

        $query = $action === 'index' ? [] : ['action' => $action];
        $query = array_merge($query, $params);

        $url = 'index.php' . ($query ? '?' . http_build_query($query) : '');
        header('Location: ' . $url);
        exit;
    }
    private function render(string $view, array $data = []): void
    {
        $data['flash']       = $_SESSION['flash'] ?? null;
        $data['highlightId'] = isset($_SESSION['highlight']) ? (int) $_SESSION['highlight'] : null;
        $data['csrfToken']   = $_SESSION['csrf_token'];
        unset($_SESSION['flash'], $_SESSION['highlight']); // affichage unique

        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}
