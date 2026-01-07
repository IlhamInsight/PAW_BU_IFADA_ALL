<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<div class="add_data">
		<form action="database.php" method="get">
			<fieldset>
				<legend>Customer Data:</legend>
				<input type="hidden" name="action" value="insert">

				<label for="first_name">First Name:</label><br>
				<input type="text" name="first_name" id="first_name"><br><br>

				<label for="address">Address:</label><br>
				<input type="text" name="address" id="address"><br><br>

				<button type="submit">Add Data</button>
				<button type="reset">Reset</button>
			</fieldset>
			
		</form>
	</div>

	<div class="update_data">
		<form action="database.php" method="get">
			<fieldset>
				<legend>Customer Data:</legend>
				<input type="hidden" name="action" value="update">

				<label for="customer_id">Customer ID</label><br>
				<input type="text" name="customer_id" id="customer_id"><br><br>

				<label for="first_name">First Name:</label><br>
				<input type="text" name="first_name" id="first_name"><br><br>

				<label for="address">Address:</label><br>
				<input type="text" name="address" id="address"><br><br>

				<button type="submit">Update Data</button>
				<button type="reset">Reset</button>
			</fieldset>
		</form>
	</div>

	<div class="find_data">
		<form action="database.php" method="get">
			<fieldset>
				<legend>Cari Data:</legend>
				<input type="hidden" name="action" value="select">
				<label for="customer_id">Customer ID:</label><br>
				<input type="text" name="customer_id" id="customer_id"><br><br>

				<button type="submit" name="find">Find</button>
			</fieldset>
		</form>
	</div>
</body>
</html>