<?php
/** @var array $todos */
/** @var string $csrf */

ob_start();
?>
<h1>Todos</h1>
<form method="POST" action="/todos" class="todo-form">
  <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />
  <input type="text" name="title" placeholder="Add a new todo" required />
  <button type="submit">Add</button>
</form>

<ul class="todo-list">
  <?php foreach ($todos as $todo): ?>
    <li class="todo-item <?php echo ((int)$todo['completed']) ? 'done' : ''; ?>">
      <form method="POST" action="/todos/toggle" class="inline">
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />
        <input type="hidden" name="id" value="<?php echo (int)$todo['id']; ?>" />
        <button type="submit" title="Toggle">✔</button>
      </form>
      <span><?php echo htmlspecialchars($todo['title']); ?></span>
      <form method="POST" action="/todos/delete" class="inline">
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>" />
        <input type="hidden" name="id" value="<?php echo (int)$todo['id']; ?>" />
        <button type="submit" class="danger" title="Delete">✖</button>
      </form>
    </li>
  <?php endforeach; ?>
</ul>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
