<h1>Actions</h1>

<?php if (empty(g("actions"))) { ?>
  <p>No actions in the database yet. Try <code>./bin/db/create</code>.</p>
<?php } else { ?>
  <table>
    <tr>
      <th>id</th>
      <th>name</th>
      <th>entity</th>
      <th>data</th>
      <th>inserted_at</th>
    </tr>
    <?php foreach (g("actions") as $action) { ?>
      <tr>
        <td><?= h($action["id"]) ?></td>
        <td><?= h($action["name"]) ?></td>
        <td><?= h($action["entity_type"]) ?> / <?= h($action["entity_id"]) ?></td>
        <td><code><?= h($action["data"]) ?></code></td>
        <td><?= h($action["inserted_at"]) ?></td>
      </tr>
    <?php } ?>
  </table>
<?php } ?>

<p><a href="/">Back home</a></p>
