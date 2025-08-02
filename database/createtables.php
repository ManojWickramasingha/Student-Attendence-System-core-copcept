<?php

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceappemail/database/database.php";
function clearTable($dbo, $tabName)
{
  $c = "delete from " . $tabName;
  $s = $dbo->conn->prepare($c);
  try {
    $s->execute();
    echo ($tabName . " cleared");
  } catch (PDOException $oo) {
    echo ($oo->getMessage());
  }
}
$dbo = new Database();
$c = "create table student_details
(
    id int auto_increment primary key,
    roll_no varchar(20) unique,
    name varchar(50),
    email_id varchar(100)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>student_details created");
} catch (PDOException $o) {
  echo ("<br>student_details not created");
}

$c = "create table course_details
(
    id int auto_increment primary key,
    code varchar(20) unique,
    title varchar(50),
    credit int
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_details created");
} catch (PDOException $o) {
  echo ("<br>course_details not created");
}


$c = "create table faculty_details
(
    id int auto_increment primary key,
    user_name varchar(20) unique,
    name varchar(100),
    password varchar(50)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>faculty_details created");
} catch (PDOException $o) {
  echo ("<br>faculty_details not created");
}


$c = "create table session_details
(
    id int auto_increment primary key,
    year int,
    term varchar(50),
    unique (year,term)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>session_details created");
} catch (PDOException $o) {
  echo ("<br>session_details not created");
}



$c = "create table course_registration
(
    student_id int,
    course_id int,
    session_id int,
    primary key (student_id,course_id,session_id)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_registration created");
} catch (PDOException $o) {
  echo ("<br>course_registration not created");
}
clearTable($dbo, "course_registration");

$c = "create table course_allotment
(
    faculty_id int,
    course_id int,
    session_id int,
    primary key (faculty_id,course_id,session_id)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_allotment created");
} catch (PDOException $o) {
  echo ("<br>course_allotment not created");
}
clearTable($dbo, "course_allotment");

$c = "create table attendance_details
(
    faculty_id int,
    course_id int,
    session_id int,
    student_id int,
    on_date date,
    status varchar(10),
    primary key (faculty_id,course_id,session_id,student_id,on_date)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>attendance_details created");
} catch (PDOException $o) {
  echo ("<br>attendance_details not created");
}
clearTable($dbo, "attendance_details");

$c = "create table sent_email_details
(
    faculty_id int,
    course_id int,
    session_id int,
    student_id int,
    on_date date,
    id int auto_increment primary key,
    message varchar(200),
    to_email varchar(100)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>sent_email_details created");
} catch (PDOException $o) {
  echo ("<br>sent_email_details not created");
}
clearTable($dbo, "sent_email_details");

clearTable($dbo, "student_details");
$c = "insert into student_details
(id,roll_no,name,email_id)
values
(1,'25001B','කුමාර පෙරේරා','kumara.perera.lk@gmail.com'),
(2,'25002C','නිමල් සිල්වා','nimal.silva.lk@gmail.com'),
(3,'25003D','දිනූෂ් වෙරෙසිගිලි','dinush.weresigili.lk@gmail.com'),
(4,'25004E','මිහිරා දිසානායක','mihira.dissanayake.lk@gmail.com'),
(5,'25005F','රාහුල් සමරවික‍්‍රම','rahul.samarawickrama.lk@gmail.com'),
(6,'25006G','තුෂානි මැදුරුගල','tushani.madurugala.lk@gmail.com'),
(7,'25007H','සම්පුර්ණ ලියනගේ','sampurna.liyanage.lk@gmail.com'),
(8,'25008I','හෙරත් රණසිංහ','herath.ranasinghe.lk@gmail.com'),
(9,'25009B','නිරෝෂා ගුණසේකර','nirosha.gunasekara.lk@gmail.com'),
(10,'25010C','ශිවනි විජේසේකර','shivani.wijesekara.lk@gmail.com'),
(11,'25011E','චන්දිමි ප්‍රනාන්දු','chandimi.fernando.lk@gmail.com'),
(12,'25012F','ආශානි කරුණාරත්න','ashani.karunaratna.lk@gmail.com'),

(13,'24001B','නිශ්ශංක හේවිආරච්චි','nisshanka.hewaratchchi.lk@gmail.com'),
(14,'24002C','රුවන්ත් දිල්හාර','ruwantha.dilhara.lk@gmail.com'),
(15,'24003A','සමන් ලක්වැල්ල','saman.lakwella.lk@gmail.com'),
(16,'24004S','අසිතා මෙන්ඩිස්','asitha.mendis.lk@gmail.com'),
(17,'24005U','චතුරංග ප්‍රියංගි','chathuranga.priyangi.lk@gmail.com'),
(18,'24006Q','ප්‍රියංකා වික්‍රමසිංහ','priyanka.wickramasinghe.lk@gmail.com'),
(19,'21007B','මධුෂාන් කුමාරසිංහ','madhushan.kumarasinghe.lk@gmail.com'),
(20,'24008P','කෞශල්‍යා පෙරේරා','kaushalya.perera.lk@gmail.com'),
(21,'24009Y','රවීන්ද ගුණතිලක','ravinda.gunathilaka.lk@gmail.com'),
(22,'24010R','රවිඳු ජයසේකර','ravindu.jayasekara.lk@gmail.com'),
(23,'24011T','චාමිකා අබේවර්ධන','chamika.abeywardana.lk@gmail.com'),
(24,'24012W','ධනුෂානි කෝරිලා ','dhanushani.korilla.lk@gmail.com')
";

$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>student_details populated");
} catch (PDOException $o) {
  echo ("<br>duplicate entry not add detail student details<br>");
}

clearTable($dbo, "faculty_details");
$c = "insert into faculty_details
(id,user_name,password,name)
values
(1,'Suresh','Suresh123','සුරේෂ් පෙරේරා'),
(2,'Aruni','Aruni123','අරුණි මැදුක්කර'),
(3,'Navini','Navini123','නවිනි පෙරේරා '),
(4,'Chandana','Chandana123','චන්දන වික්‍රමසිංහ'),
(5,'Madhukanta','Madhukanta123','මධුකාන්ත සේනාරත්න'),
(6,'Nandini','Nandini123','නන්දිනි හෙට්ටිඅරච්චි')";

$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

clearTable($dbo, "session_details");
$c = "insert into session_details
(id,year,term)
values
(1,2025,'SPRING SEMESTER'),
(2,2025,'AUTUMN SEMESTER'),
(3,2024,'SPRING SEMESTER')";

$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

clearTable($dbo, "course_details");
$c = "insert into course_details
(id,title,code,credit)
values
  (1,'Database management system lab','CO321',2),
  (2,'Pattern Recognition','CO215',3),
  (3,'Data Mining & Data Warehousing','CS112',4),
  (4,'ARTIFICIAL INTELLIGENCE','CS670',4),
  (5,'THEORY OF COMPUTATION ','CO432',3),
  (6,'DEMYSTIFYING NETWORKING ','CS673',1)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

//if any record already there in the table delete them
clearTable($dbo, "course_registration");
$c = "insert into course_registration
  (student_id,course_id,session_id)
  values
  (:sid,:cid,:sessid)";
$s = $dbo->conn->prepare($c);
//iterate over all the 24 students
//for each of them chose max 3 random courses, from 1 to 6

for ($i = 1; $i <= 24; $i++) {
  for ($j = 0; $j < 3; $j++) {
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 1 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 1]);
    } catch (PDOException $pe) {
    }

    //repeat for session 2
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 2 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 2]);
    } catch (PDOException $pe) {
    }

    //repeat for session 3
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 2 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 3]);
    } catch (PDOException $pe) {
    }
  }
}


//if any record already there in the table delete them
clearTable($dbo, "course_allotment");
$c = "insert into course_allotment
  (faculty_id,course_id,session_id)
  values
  (:fid,:cid,:sessid)";
$s = $dbo->conn->prepare($c);
//iterate over all the 6 teachers
//for each of them chose max 2 random courses, from 1 to 6

for ($i = 1; $i <= 6; $i++) {
  for ($j = 0; $j < 2; $j++) {
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 1 and fac_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 1]);
    } catch (PDOException $pe) {
    }

    //repeat for session 2
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 2 and student_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 2]);
    } catch (PDOException $pe) {
    }

    //repeat for session 3
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 2 and student_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 3]);
    } catch (PDOException $pe) {
    }
  }
}
