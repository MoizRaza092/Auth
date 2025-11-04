<?php

$connection = new mysqli('localhost', 'root', '', 'auth', 3306);
if ($connection->connect_error) {
    echo "there is an error in connecting to database";
    die();
}
echo "";


if ($_SERVER['REQUEST_METHOD']=='GET') 
    {
        if (isset($_GET['token'])) 
        {
            $usertoken=$_GET['token'];
            $sql="select *from members where token='$usertoken'";
            $result=mysqli_query($connection,$sql);

            if ($result-> num_rows==0)
                {
                    echo "<script> Alert('Stay In Your Limits!!') </script>";
                    exit();
                }

            while ($dbtoken=mysqli_query_fetch_assoc($result)) 
                {
                    $userdata=$dbtoken;
                    $match=strcmp($userdata['token'],$usertoken);
                }

            if ($match==0) 
                {
                    $sql="Update users set is_verified+'1' , token='null' , where id={$userdata['id']}";
                    $result=mysqli_query($connection,$sql);

                    if ($result) 
                        {
                            echo "<script>alert('Email Is Verified!!')</script>";
                        }
                }
        }
            
        else 
            {
                echo "<script> Alert('Stay In Your Limits') </script>";
                header("Location: index.php");
            }
    }

else 
    {
        header("Location: index.php");
    }







?>