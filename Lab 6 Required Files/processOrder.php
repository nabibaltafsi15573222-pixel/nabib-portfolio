<!doctype html>
<html>
<body>
<?php 

// check that ALL the variables have been submitted.
// when checking form inputs we should be as picky as possible. if one thing is wrong don't process the order.
// its better to have the program fail rather than try to continue with bad input data.

// please ensure that these names match EXCATLY the names set in the HTML form, many people often forget to assign a name to the <select> tag.
// When using $_GET or $_POST you should ALWAYS check that the variable you want has been set before trying to access its contents.
if(isset($_GET['customerName'], $_GET['customerAddress'], $_GET['Fruit'], $_GET['Quantity'], $_GET['CouponCode']))
{
	// please note: a variable is considered 'set' even if it is an empty string.
	
	// An analogy is that If I give you a blank sheet of paper, that is not the same as me not giving you any paper at all.
	// A blank sheet of paper is still considered 'something' even though its blank.
	
	// if the user clicks submit without typing in any details, the variables are still considered to be 'set' to an empty string.
	// but the HTML 'required' should prevent this.
	
	// lets copy the data into normal variables so they are easier to work with.
	$custName = $_GET['customerName'];
	$custAddr = $_GET['customerAddress'];
	$fruit = $_GET['Fruit'];
	$quantity = $_GET['Quantity'];
	$couponCode = $_GET['CouponCode'];
	
	$totalPrice = $quantity * 18;
	
	echo "Customer Name: $custName <br/>";
	echo "Customer Address: $custAddr <br/>";
	// you can do the rest. 
	
	
	
}
else 
{
	// ideally this should never happen. but we should code for it just in case.
	echo "You did not provide any data";
}	