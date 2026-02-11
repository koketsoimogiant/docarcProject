<!DOCTYPE html>
<html>
<head>
	<title>Learn PHP with W3SCHOOLS</title>
</head>
<body>
	<div class="container">
		<div class="header">
			<h1>Learning PHP on my local server</h1>
		</div>
		<div class="main">
			<?php
				// Create an object class with definition
				Class Car {
					function Car()
					{
						$this->model = 'VW';
						$this->color = 'ambient blue';
					}
				}

				// Create a new instance of a car object
				$Jason = new Car();

				// Show the object's properties
				print $Jason->model;
				print $Jason->color;
			?>
		</div>
		<div class="footer">
			<h5>We're still learning &reg; 2018</h5>
		</div>
	</div>
</body>
</html>