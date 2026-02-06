<?php
//registration
$Name=filter_input(INPUT_POST,'name');
$Lastname=filter_input(INPUT_POST,'lasname');
$Email=filter_input(INPUT_POST,'email');
$Date_in=filter_input(INPUT_POST,'date_in');
$Date_out=filter_input(INPUT_POST,'date_out');
$CreditCardType=filter_input(INPUT_POST,'creditcard');
$CreditCardNumber=intval(filter_input(INPUT_POST,'cardnumber'));
$Exp_date=filter_input(INPUT_POST,'exp_date');
$SecurityCode=intval(filter_input(INPUT_POST,'security_code'));
$Guest=intval(filter_input(INPUT_POST,'guest_number')); //intval, to grab a text and convert to a number
$RoomNumber=intval(filter_input(INPUT_POST,'room_number')); // intval, to grab a teaxt and convert to a number


//stable connection variables

   $host="localhost";
   $dbusername="root";
   $dbpassword="";
   $dbname="hotelproject";

//connection variable

   $conn=new mysqli($host,$dbusername,$dbpassword,$dbname);

    If (mysqli_connect_error()){
    	    	die('Connect Error  ('. mysqli_connnect_errno() .')' //if there is an error return the error in php, with expecifications and which line
    	    		.mysqli_connect_error());
             }
    	    else{
    	    	//$ sql name of the variable that takes the values ​​to send them to the database
            $sql="INSERT INTO registration (room_number,r_guest_number ,name,lastname,email,date_in,date_out,creditcard,cardnumber,exp_date,security_code) 
             values('$RoomNumber','$Guest','$Name','$Lastname','$Email','$Date_in','$Date_out','$CreditCardType','$CreditCardNumber','$Exp_date','$SecurityCode' )";
             
           

             //this if if the connection is successful, then a message appears that the record has been put in the table
              if ($conn->query($sql)){
             	echo "Send";
              	//Then if they were not inserted, then an else appears, so that it sends a message because it did not come out
              }else{
                echo "Error: ".$sql."<br>". $conn->error;

              }

              $conn->close(); //closes the connection
             }
        

              ?>

