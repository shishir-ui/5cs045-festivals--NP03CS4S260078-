<?php
	require 'connect.php';

	if (isset($_POST['submit'])){
	 	$festival_name = $_POST['name'];
	 	$days = $_POST['days'];
	 	$city_id = $_POST['city_id'];

	 	$stmt = $pdo->prepare("INSERT INTO exam_festivals(`festival_name`, `days`, `city_id`) VALUES (:festival_name, :days, :city_id)");


	 	$stmt->bindParam(':festival_name', $festival_name);
	 	$stmt->bindParam(':days', $days);
	 	$stmt->bindParam(':city_id', $city_id);

	 	$stmt->execute();


	 	header("Location: index.php");
	 	exit();

	 }

	$stmt = $pdo->query("SELECT 
		exam_festivals.festival_name,
		exam_festivals.days,
		exam_cities.city_name 
		FROM exam_festivals
		Inner Join exam_cities
		ON exam_festivals.city_id = exam_cities.city_id");

	$festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);




 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>festival</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Festivals</h1>

	<form method="POST">

		<label for="name">festival_name</label>
		<input type="text" name="name" placeholder="festival name">

		<br><br>

		<label for="days">days</label>
		<input type="number" name="days" placeholder="days">

		<br><br>

		<label for="city_id">city_id</label>
		<input type="number" name="city_id" placeholder="city id">

		<br><br>
		
		<button type="submit" name="submit">submit</button>

		<br><br> 

	</form>

	<table>
		<tr>
			<th>festival_name</th>
			<th>days</th>
			<th>city_name</th>
		</tr>


		<?php foreach ($festivals as $fest): ?>
		<tr>
		    <td><?= htmlspecialchars($fest['festival_name']) ?></td>
		    <td><?= htmlspecialchars($fest['days']) ?></td>
		    <td><?= htmlspecialchars($fest['city_name']) ?></td>
		</tr>
		<?php endforeach; ?>

		
	</table>

</body>
</html>

