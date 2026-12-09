<h1><?= h(g("h1")) ?></h1>

<form method="POST">
  <input name="myName" placeholder="Your Name" value="<?= h(g("name")) ?>">
  <button>Go</button>
</form>

<p>
  Same thing, as JSON: <a href="/api.php?name=<?= urlencode(g("name") ?: "World") ?>">/api.php?name=<?= h(g("name") ?: "World") ?></a>
</p>
