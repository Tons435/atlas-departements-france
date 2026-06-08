<!DOCTYPE html>
	<html>
		<head>
		<meta charset="UTF-8">
			<title>Atlas dynamique des risques naturels en France</title>
			<!--ajout du css leaflet-->
			 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
			integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
			crossorigin=""/>
			
			<!--ajout du fichier javascript-->
			 
			 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
				 integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
				 crossorigin=""></script>
			
				 
				 <!--hauteur de la carte Leaflet-->
			<link rel="stylesheet" href="css_leaflet.css">
		</head>
		<body>

			<h1>Atlas dynamique des departements de France</h1>
			
			
			<div id="section_container">
				<div class="row">
				<!--COLONNE GAUCHE : zone de texte SQL-->
				<div id="column1">
					<h3>Requête SQL</h3>
					<h4> exemple de requete : 
					select nom , geom 
					from departements 
					where code = '75'</h4>

					<form name="query_form" 
								action="<?php echo $_SERVER['PHP_SELF'] ?>" 
								method="GET">

						<textarea
							name="query_string"
							id="query_string_id"
							rows="27"
							cols="45"
							wrap="hard"
							placeholder="Écris ta requête SQL ici...">
							<?php putSQL('query_string') ?>
						</textarea>

						<button name="submit_spatial_query">
							<b>Envoyer la requête</b>
						</button>

					</form>
				</div>

				<!--COLONNE DROITE : carte Leaflet-->
				<div id="column2">
			
				<!--ajout de l'element div de la carte-->
				 
				  <div id="map"></div>
						  </div>

				</div>
			</div>
				  
					
					
					<?php

					function dumpVar($var){
						echo '<pre>';
							print_r($var);
						echo '</pre>';
					}

					function putSQL($query_string) {
						echo (isset($_GET[$query_string]) ? $_GET[$query_string] : '');
					}

					function prepareQueryCore($query_core){
						if( !empty($query_core) ){
							$query_core = str_replace(';', '', $query_core);
						} else {
							$query_core = "SELECT 1 as id, ST_GEOMFROMTEXT('POINT (0 0)', 4326) as geom";
						}
						return $query_core;
					}

					function prepareGeoJsonQuery($query_core) {
						$boilerplate = "
						SELECT ST_ASGEOJSON(core.*) as feature
						FROM (
							{$query_core}
						) as core;";
						return $boilerplate;
					}

					function prepareValidGeojson($geojson_query, $conn){
						$geojson_string = '';
						$curs = pg_query($conn, $geojson_query);
						$geojson_data = pg_fetch_all($curs);
						dumpVar($geojson_data);
						
						foreach($geojson_data as $index => $feature_row){
							$feature = $feature_row['feature'];
							$feature = $feature.',';
							$geojson_string .= $feature;
						}
						
						$geojson_string = substr($geojson_string, 0, -1);
						$geojson_string = "{
							type: 'FeatureCollection',
							features:[{$geojson_string}]
						}";
						
						return $geojson_string;
					}

					// connexion a la base de donnee
					$connection_string = "host=localhost dbname=departement_metropolitaine password=Tons2150@ user=postgres port=5432";
					$conn = pg_connect($connection_string);

					$textarea_query = isset($_GET['query_string']) ? $_GET['query_string'] : '';
					$clean_query = prepareQueryCore($textarea_query);
					$query_string = prepareGeoJsonQuery($clean_query);
					$geojson = prepareValidGeojson($query_string, $conn);

					dumpVar($_GET);
					echo $geojson;

					echo "<script> const geojsonFeature = {$geojson} </script>";

					?>
					
					<!--lien du fichier js de la carte-->
					<script src="leaflet.js"></script>

			
		</body>
	</html>
