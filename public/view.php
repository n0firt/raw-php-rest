<!doctype html>
<html lang="en">

<body>
  <div id="json-viewer"></div>
  <script src="https://cdn.jsdelivr.net/npm/@textea/json-viewer@3"></script>
  <script>
    (async function init() {
      const response = await fetch("http://localhost:<?= $_ENV['NGINX_PORT'] ?>/api/v1");
      const data = await response.json();
      new JsonViewer(data).render("#json-viewer");
    })();
  </script>
</body>

</html>