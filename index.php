<html>
	<head>	
		<!-- regular CSS for page -->	
		<link rel="stylesheet" type="text/css" href="style.css">
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		
		<?php
			// set up variables and arrays 
			$beername = array();
			$style = array();
			$whobrew = array();					
			$abv = array();					
			$hops = array();
			$srm = array();
			$status = array();
			$beernamel = array();
			$tapLinks = array();

			
			// set URL/Paths for csv and recipe pages - configurable via environment variable
			// Check multiple sources for environment variable (Docker, Apache, etc.)
			$beersurl = getenv('BEERS_CSV_URL') ?: 
			            (isset($_ENV['BEERS_CSV_URL']) ? $_ENV['BEERS_CSV_URL'] : 
			            (isset($_SERVER['BEERS_CSV_URL']) ? $_SERVER['BEERS_CSV_URL'] : 
			            "https://docs.google.com/spreadsheets/d/e/2PACX-1vQT-5iyhLm7o6I1AvjYxCqhf9AQV4tqhOlGQx8geyuzOms08Rzf2-g1uIYWoS1J0TVp3DGcZ3-F_5Gs/pub?gid=524162896&single=true&output=csv"));
			
			// Initialize tap links array (for recipe links if needed)
			for ($i = 1; $i <= 6; $i++) {
				$tapLinks[$i] = "";
			}
			
			// writes csv info into arrays
			$handle = fopen($beersurl, "r");
				while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
					$beername[$data[0]] = $data[1];
					$style[$data[0]] = $data[2];
					$whobrew[$data[0]] = $data[3];
					$abv[$data[0]] = $data[4];
					$hops[$data[0]] = $data[5];
					$srm[$data[0]] = $data[6];
					$status[$data[0]] = $data[7];
					$beernamel[$data[0]] = $data[8];
				}
			fclose($handle);
			
			// Function to check if a tap should be displayed (not a placeholder)
			function isTapActive($beerNum, $beername) {
				return isset($beername[$beerNum]) && 
				       $beername[$beerNum] !== "BeerName" && 
				       trim($beername[$beerNum]) !== "";
			}
			
			// Determine which taps are active
			$activeTaps = array();
			for ($i = 1; $i <= 6; $i++) {
				if (isTapActive("Beer" . $i, $beername)) {
					$activeTaps[] = $i;
				}
			}
		?>
	</head>
	<div id="wrap">
	<body>
		<div id="header">
			<div id="headerboxa">
				<br />
				<?php
					$date=getdate(date("U"));
					print("$date[month] <br /> $date[mday], $date[year]");
				?>
			</div>
			<div id="headerboxa">
				<img src="/images/DB Logo.png" height="100">
			</div>		
			<div id="headerboxb">
				<h1>Dispatch Taplist</h1>
			</div>
		</div>	
		<br />
		<!-- Background div for column headers -->
		<div id="TitleBarBack">
		</div>
		
		<div id="TitleBarBeerPic">
		</div>
		
		<div id="TitleBarBeerName">
		Beer
		</div>
		
		<div id="TitleBarInfo">
		Details
		</div>
		
		<div id="TitleBarKeg">
		Faucet
		</div>
		
		<?php
			// Dynamically render active taps
			$tapPosition = 0;
			foreach ($activeTaps as $tapNum) {
				$beerKey = "Beer" . $tapNum;
				$tapPosition++;
				
				// Alternate row styles for visual variety
				$rowClass = ($tapPosition == 1) ? "content-row1a" : (($tapPosition % 2 == 0) ? "content-row2" : "content-rowe");
				$rowInnerClass = ($tapPosition == 1) ? "" : (($tapPosition % 2 == 0) ? "content-row2a" : "");
				
				if ($rowClass == "content-row2") {
					echo "<!-- Tap " . $tapNum . " -->\n";
					echo "<div id=\"content-row2\">\n";
					echo "	<div id=\"content-row2g\"></div>\n";
					echo "	<div id=\"content-row2a\">\n";
				} else {
					echo "<!-- Tap " . $tapNum . " -->\n";
					echo "<div id=\"" . $rowClass . "\">\n";
				}
		?>
			<div id="BeerPic">
				<img src="/images/SRM <?php echo htmlspecialchars($srm[$beerKey]); ?>.png" alt="SRM <?php echo htmlspecialchars($srm[$beerKey]); ?>" style="max-height: 150px; height: auto;">
			</div>	
			<div id="<?php echo htmlspecialchars($beernamel[$beerKey]); ?>">
				<?php echo "<h1>", htmlspecialchars($beername[$beerKey]), "</h1>";
					echo "<h2>", htmlspecialchars($style[$beerKey]), "<br />", htmlspecialchars($whobrew[$beerKey]), "</h2>"; ?>
			</div>
			<div id="BeerInfo">
				<?php echo htmlspecialchars($abv[$beerKey]); ?>
				<br /><h2>ABV</h2>
			</div>
			<div id="BeerStatus">
				<img src="/images/kegs/<?php echo htmlspecialchars($status[$beerKey]); ?>.png" alt="Keg Status" style="max-width: 80px; width: auto;">
			</div>
		<?php
				if ($rowClass == "content-row2") {
					echo "	</div>\n";
					echo "</div>\n";
				} else {
					echo "</div>\n";
				}
			}
		?>

		</div>
		
		<!-- this overlays a graphic that gives a little more grunge look to everything -->
		<span></span>
		
		<!-- overlay divs for links to recipes -->
		<?php
			// Only create link overlays for active taps
			$linkTop = 157; // Starting position for first tap
			foreach ($activeTaps as $tapNum) {
				$linkId = "links" . $tapNum;
				$linkUrl = $tapLinks[$tapNum];
				if ($linkUrl) {
					echo "<a target=\"_blank\" href=\"" . htmlspecialchars($linkUrl) . "\">";
				}
				echo "<div id=\"" . $linkId . "\" style=\"top: " . $linkTop . "px;\"></div>";
				if ($linkUrl) {
					echo "</a>";
				}
				$linkTop += 180; // Each tap row is 180px tall
			}
		?>
	</body>
</html>
