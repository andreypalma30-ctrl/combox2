<?php

require('config/database.php');
    //Get dat from html form
    $f_name =  $_POST ['Fname'];
    $l_name =  $_POST ['Lname'];
    $m_phone = $_POST ['Pnumber'];
    $e_mail =  $_POST ['email'];
    $p_asseword = $_POST ['pswd'];
    $pass_enc = md5($p_asseword);

    $sql_validation = "select u.email from users u where u.email = '$e_mail'";
    $res_validation = pg_query($supabase_conn, $sql_validation);

    if ($res_validation && pg_num_rows($res_validation) > 0) {
    echo "<script>alert('Este correo ya está registrado');</script>";
    header("refresh:0;url=register.html");
    exit();
        }

    $sql_validation = "select u.mobile_phone from users u where u.mobile_phone = '$m_phone'";
    $res_validation = pg_query($supabase_conn, $sql_validation);

    if ($res_validation && pg_num_rows($res_validation) > 0) {
        echo "<script>alert('Este teléfono ya está registrado');</script>";
        header("refresh:0;url=register.html");
        exit();
    }



    $sql="
    insert into users (firstname, lastname, mobile_phone, email, password)
    values ( '$f_name', '$l_name', '$m_phone', '$e_mail', '$pass_enc')
    ";

    
    $supabase_res=pg_query($supabase_conn,$sql);

   
    if($supabase_res){
        echo"<br>Data inserted succesfully into database";

    } else{
        echo"<br>Error inserting data into database";

    }

    echo "<script>alert('User has been created successfully')</script>";
    header("refresh:0;url=login.html");
    

















    /*echo "Firtstname is:". $f_name;
    echo "Laststname is:". $l_name;
    echo "phone is:". $m_phone;
    echo "email is:". $e_mail;
    echo "password is:". $p_asseword;
     if($local_res){
        echo"<br>Data inserted succesfully into database";

    } else{
        echo"<br>Error inserting data into database";

    }
        $local_res=pg_query($local_conn,$sql);

   */

?>