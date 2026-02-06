<?php

//Booking
$Checking_in=filter_input(INPUT_POST,'idatein');
$Checking_out=filter_input(INPUT_POST,'idateout');
$Contact_person=filter_input(INPUT_POST,'contactperson');
$Guest=intval(filter_input(INPUT_POST,'guest_number'));//intval, to grab a text and convert to a number




//stable connection variables
   $host="localhost";
   $dbusername="root";
   $dbpassword="";
   $dbname="hotelproject";

//connection variable
   $conn=new mysqli($host,$dbusername,$dbpassword,$dbname);

    If (mysqli_connect_error()){
    	    	die('Connect Error  ('. mysqli_connnect_errno() .')'//if there is an error return the error in php, with expecifications and which line
    	    		.mysqli_connect_error());
             }
    	    else{
    	    	  //$ sql name of the variable that takes the values ​​to send them to the database
            $sql="INSERT INTO booking (guest_number,idatein,idateout,contactperson) 
             values('$Guest','$Checking_in','$Checking_out','$Contact_person')";

             
              
             //this if if the connection is successful, then a message appears that the record has been put in the table
              if ($conn->query($sql)){
             	echo "Nuevo record insertado exitosamente";
              	//Luego si no se insertaron pues sale un else,para que envie un mensaje por que no salio
              }else{
                echo "Error: ".$sql."<br>". $conn->error;

              }

              $conn->close();//closes the connection
             }
        

              ?>