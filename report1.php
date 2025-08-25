<html>
<?php
$user = 'root';
$password = 'isha';
$database = 'society_management';
$servername='localhost';
$mysqli = new mysqli($servername, $user,
                $password, $database);
 
// Checking for connections
if ($mysqli->connect_error) {
    die('Connect Error (' .
    $mysqli->connect_errno . ') '.
    $mysqli->connect_error);
}
 

$sql = "SELECT * FROM visitor_entry where vtime between '2022-11-14' and '2022-11-17'";
$result=mysqli_query($mysqli,$sql);
mysqli_num_rows($result);
echo 'hi';
if(mysqli_num_rows($result)==0)
{
  echo "No record found";
}else {
/*$result = $mysqli->query($sql);
$mysqli->close();*/
                // while($rows=mysqli_fetch_array($sql))
                ?><table>
                <?php foreach($result as $rows)
                {
            ?>
            <tr>
                <!-- FETCHING DATA FROM EACH
                    ROW OF EVERY COLUMN -->
                <td><?php echo $rows['vistype'];?></td>
                <td><?php echo $rows['visname'];?></td>
                <td><?php echo $rows['phno'];?></td>
                <td><?php echo $rows['addr'];?></td>
                <td><?php echo $rows['build_no'];?></td>
                <td><?php echo $rows['flat_no'];?></td>
                <td><?php echo $rows['vehno'];?></td>
                <td><?php echo $rows['vtime'];?></td>
            </tr>
            <?php
                }
                  }
                
            ?>
        </table>
 

