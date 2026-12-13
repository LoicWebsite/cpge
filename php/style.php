<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<?php
	// la date de modification force le rechargement du style après une mise à jour
	$versionStyle = @filemtime(__DIR__ . '/../css/concours.css');
	$configSite = require __DIR__ . '/config.local.php';
	$googleAnalyticsId = $configSite['google_analytics_id'] ?? '';
	if (!is_string($googleAnalyticsId)) {
		throw new RuntimeException('Identifiant Google Analytics invalide dans php/config.local.php.');
	}
	$googleAnalyticsId = trim($googleAnalyticsId);
	unset($configSite);
?>
<link rel="stylesheet" href="css/concours.css<?php echo $versionStyle ? '?v=' . $versionStyle : ''; ?>">
 <!-- <script src="https://kit.fontawesome.com/75ff54ab34.js" crossorigin="anonymous"></script>  -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<?php if ($googleAnalyticsId !== ''): ?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo rawurlencode($googleAnalyticsId); ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', <?php echo json_encode($googleAnalyticsId, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR); ?>);
</script>
<?php endif; ?>