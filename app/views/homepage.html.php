<h1><?= h(g("h1")) ?></h1>

<form method="POST">
  <input name="myName" placeholder="Your Name" value="<?= h(g("name")) ?>">
  <button>Go</button>
</form>

<p>Next, <a href="/actions.php">a page that reads from Postgres</a>.</p>
