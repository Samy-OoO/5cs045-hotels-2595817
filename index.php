<?php
	require_once __DIR__ . "/connect.php";

	$pdo->exec("
		CREATE TABLE IF NOT EXISTS exam_hotels (
			hotel_id INT AUTO_INCREMENT PRIMARY KEY, 
			hotel_name VARCHAR(100) NOT NULL, 
			price INT NOT NULL, 
			city_id INT NOT NULL, 

			FOREIGN KEY (city_id) REFERENCES exam_cities(city_id)
		);
	");

	$join_select = "SELECT h.hotel_name AS hotel_name, 
						   h.price AS price, 
						   c.city_name AS city_name
					FROM exam_hotels AS h
					JOIN exam_cities AS c ON h.city_id = c.city_id";

	$method = $_SERVER['REQUEST_METHOD'];
	$action = "";

	$hotels = [];
	$cities = $pdo->query("SELECT * FROM exam_cities")->fetchAll();
	

	if ($method === 'POST') {
		$data = $_POST;
		$action = $data['action'];

		switch ($action) {
			case "add":
				$stmt = $pdo->prepare("
					INSERT INTO exam_hotels (hotel_name, price, city_id) 
					VALUES (?, ?, ?);
				");
				$stmt->execute([ trim($data['hotel_name']), $data['price'], $data['city_id'] ]);
				header("Location: index.php");
				exit;
		}
	}

	$hotels = $pdo->query($join_select . " ORDER BY h.price")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel='stylesheet' href='style.css'>
</head>

<body>

	<h1>Hotels</h1>


	<h2>Insert</h2>
	<form method='post'>
		<input type='hidden' name='action' value='add'>

		<label for='add_hotel_name'>Hotel: </label>
		<input type='text' name='hotel_name' id='add_hotel_name' required>

		<label for='add_price'>Price: </label>
		<input type='number' name='price' id='add_price' min='0' required>

		<label for='add_city_id'>City: </label>
		<input type='number' name='city_id' id='add_city_id' min='1' required>

		<button type='submit'>Add Hotel</button>
	</form>


	<br><br><hr><br><br>


	<h2>Hotels</h2>

	<table>
		<tr>
			<th>Hotel</th>
			<th>Price</th>
			<th>City</th>
		</tr>

		<?php if (empty($hotels)): ?>
			<tr>
				<td colspan='3'>No hotels registered...</td>
			</tr>
		<?php else: ?>
			<?php foreach($hotels as $hotel): ?>
				<tr>
					<td><?= htmlspecialchars($hotel['hotel_name']) ?></td>
					<td><?= htmlspecialchars($hotel['price']) ?></td>
					<td><?= htmlspecialchars($hotel['city_name']) ?></td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
	</table>
</body>
</html>