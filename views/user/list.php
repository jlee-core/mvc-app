<?php include __DIR__ . '/../templates/header.php'; ?>

<h2>ユーザー一覧</h2>
<table border="1" cellpadding="8">
  <thead>
    <tr>
      <th>ID</th>
      <th>名前</th>
      <th>部署</th>
      <th>プロジェクト</th></th>
      <th>役職</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $user): ?>
      <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['department_name']) ?></td>
        <td><?= htmlspecialchars($user['project_name']) ?></td>
        <td><?= htmlspecialchars($user['role_name']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../templates/footer.php'; ?>