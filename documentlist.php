<?php
include 'session.php';
if (isset($_POST['cancel'])) {
	header("location: admin.php");
} elseif (isset($_POST['submit']) && !empty($_FILES['uploaded_file'])) {
	$path = "uploads/";
	$path = $path . basename($_FILES['uploaded_file']['name']);
	if (move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $path)) {
		// if successful insert details into the database.
		$name = basename($_FILES['uploaded_file']['name']);
		$size = basename($_FILES['uploaded_file']['size']);
		$type = basename($_FILES['uploaded_file']['type']);
		$lastmodded = date("d-m-y H:i:s", fileatime($acualfile));
		if (!isset($_POST['permission'])) {
			$permission = "public";
		} else {
			$permission = "private";
		}
		header("location: recorddox.php?doc_name=$name&doc_size=$size&doc_type=$type&doc_mod_date=$lastmodded&doc_owner=$session_userid&doc_access=$permission");
	} else {
		echo "<div class='alert btn-danger alert-dismissable fade in' style='width: 100%; z-index: 1; position: fixed; opacity: .95; top: 1em;'>" .
			"<span class='glyphicon glyphicon-warning'></span>" .
			"<a href='documentlist.php' class='close'  aria-label='close'>&times;</a>" .
			"<p>No file has been chosen, please try again carefully.</p>" .
			"</div>";
	}
}
?>

<!-- =============================================================================================================== -->

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- 3 meta tags first; any content *after* these tags -->

	<title>Document List | Docs-Archivia</title>

	<link href="http://netdna.bootstrapcdn.com/bootstrap/3.1.1/css/bootstrap.min.css" rel="stylesheet" />
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<script src="http://netdna.bootstrapcdn.com/bootstrap/3.1.1/js/bootstrap.min.js"></script>
	<link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
	<style type="text/css">
		body {
			background-color: #242424;
		}

		td>a {
			text-decoration: none;
			/*padding: 15px 100% 15px 15px;*/
			margin: 0;
			width: 100%;
		}
	</style>
</head>

<body>
	<div class="jumbotron text-center">
		<h1>Documents List</h1>
	</div>

	<div class="container">
		<div class="well well-lg">
			<form enctype="multipart/form-data" action="documentlist.php" method="POST">
				<h5>Upload your file</h5>
				<input type="file" name="uploaded_file" id="uploaded_file"></input><br />
				<input type="submit" name="submit" value="Upload"></input>&nbsp;
				<input type="submit" name="cancel" value="Go Back"></input><br>
				<input type="checkbox" name="permission"> <span style="font-weight: bolder;">Is Private?</span>
			</form>
		</div>

		<div class="well well-lg" style="max-height: 3em;">
			<?php
			if (isset($_GET['set'])) {
				// than display successful.
				echo "<p>File: <span style='color: turquoise; background-color: black; padding: 4px; border-radius: 4px;'>*" . $_GET['name'] . "</span>" .
					" | Size: <span style='color: white; background-color: black; padding: 4px; border-radius: 4px;'>" . $_GET['size'] . "</span>" .
					" uploaded successfully</p>";
			}

			if (isset($_GET['fail'])) {
				// If the operation is not successful
				echo "<h4 style='color: ;'>incorrect credentials, please try again carefully</h4>";
			}
			?>
		</div>

		<div class="well well-lg" style="background-color: white;">
			<form action="deletedox.php" method="post">
				<table cellpadding="0" cellspacing="0" border="0" class="table table-hover table-condensed">
					<thead>
						<tr>
							<td>File Name</td>
							<td>File Size</td>
							<td>File Type</td>
							<td>Uploaded By</td>
							<td>Date Modified</td>
							<td>Permissions</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$sql = "SELECT * FROM it_dev.document INNER JOIN it_dev.user ON user.id = document.doc_owner;";
						$results = $conn->query($sql);

						if ($results->num_rows > 0) {
							while ($row = $results->fetch_assoc()) {
								// display from database and reference the upload folder accordingly
								echo '
								<tr>
									<td>
										<a id="filename" download="" href="uploads/' . $row['doc_name'] . '">' . $row['doc_name'] . '</a>
									</td>
									<td>
										<p id="filesize">' . $row['doc_size'] . ' bytes</p>
									</td>
									<td>
										<p id="type">' . $row['doc_type'] . '</p>
									</td>
									<td>
										<p id="owner">' . $row['firstname'] . ' ' . $row['surname'] . '</p>
									</td>
									<td>
										<p id="datemod">' . $row['doc_mod_date'] . '</p>
									</td>
									<td>
										<p id="permissions">' . $row['doc_access'] . '</p>
									</td>
									<td>
										<input type="submit" name="deleteDoc" value="Delete" class="glyphicon glyphicon-cross">
									</td>
								</tr>';
							}
						}
						?>
					</tbody>
				</table>
			</form>
		</div>
	</div>

</body>

</html>