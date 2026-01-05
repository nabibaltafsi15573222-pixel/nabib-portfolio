<html>
    <head>
        <title>previous orders</title>
</head>
<body>
    <?php
        $filename = "data.txt";
$handle = fopen($filename, "r");

if ($handle) {
    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
$data = explode(",", $line);
echo "<div class='orderbox'>";
echo "<p><b>Name:</b> " . $data[0] . "</p>";
echo "<p><b>Address:</b> " . $data[1] . "</p>";
echo "<p><b>Postcode:</b> " . $data[2] . "</p>";
echo "<p><b>Fruit:</b> " . $data[3] . "</p>";
echo "<p><b>Price:</b> $" . $data[4] . "</p>";
echo "<p><b>Quantity:</b> " . $data[5] . "</p>";
echo "<p><b>Discount Code:</b> " . $data[6] . "</p>";
echo "<p><b>Total:</b> $" . $data[7] . "</p>";
echo "</div>";
    }
    fclose($handle);
} else {
    echo "Unable to open file.";
}
        ?>
        </body>
        </html>


