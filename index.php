
<?php
include 'database/db.php'; // 引入剛才的連線檔
$sql="select * from w_condition;";
$stim=$pdo->query($sql);

?>


<html>

    <head> 
        <title>天氣預報系統</title>
    </head>
    <body>
<?php 
  
 // print_r($stim->fetchAll(PDO::FETCH_ASSOC));
/*
 $a=[10,22,"地區"=>"高雄","2026/03/30"]; //一維陣列

 echo $a["地區"];

foreach($a as $row)
{
    echo $row;
}
echo "<br>";
 $b=[
   "台南"=>["id"=>1,"temperature"=>29,"rain"=>45,"wet"=>80,"w_time"=>"2026/03/30"],
   "高雄"=>["id"=>2,"temperature"=>28,"rain"=>45,"wet"=>70,"w_time"=>"2026/03/30"]
];

echo $b["高雄"]["w_time"];    //二維陣列
echo $b["台南"]["w_time"];
echo "<hr>";

foreach($b as $row)
{
    echo $row["temperature"];
    echo  "<br>";
}
*/

$stim2=$stim->fetchAll(PDO::FETCH_ASSOC);
foreach($stim2 as $row)
{
    echo "id=";
    echo $row["id"];
    echo "溫度=";
    echo $row["temperature"];
    echo "雨量=";
    echo $row["rain"];
     echo "濕度=";
    echo $row["wet"];
     echo "時間:";
    echo $row["w_time"];
     echo "地區:";
    echo $row["area"];
    echo "<br>";
}



?>
 

</body>
</html>