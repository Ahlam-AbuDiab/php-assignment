<html>
<head>
    <title>Students</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">

</head>
 <style>
        thead tr {
            border-bottom: 2px solid #000; 
        }
    </style>
<body>
    <?php
    $students = array(
        array("stdNo"=>"20003","stdName"=>"Ahmed Ali","stdEmail"=>"ahmed@gmail.com","stdGAP"=>88.7),
        array("stdNo"=>"30304","stdName"=>"Mona Khalid","stdEmail"=>"mona@gmail.com","stdGAP"=>78.5),
        array("stdNo"=>"10002","stdName"=>"Bilal Hamza","stdEmail"=>"bila@gmail.com","stdGAP"=>98.7),
        array("stdNo"=>"10005","stdName"=>"Said Ali","stdEmail"=>"said@gmail.com","stdGAP"=>98.7),
        array("stdNo"=>"10007","stdName"=>"Mohammed Ahmed","stdEmail"=>"mohammed@gmail.com","stdGAP"=>98.7),
    );
    ?>
    <table class="table table-striped table-borderless">
        <thead class="table-light table-bordered ">
        <tr>
            <th>#</th>
            <th>stdNo</th>
            <th>stdName</th>
            <th>stdEmail</th>
            <th>stdGAP</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        foreach($students as $student){?>
        <tr>
            <td>
                <?php echo $no++;?>
            </td>
            <td>
               <?php
                echo $student["stdNo"]
               ?>
            </td>
            <td>
              <?php
             echo $student["stdName"]
              ?>
            </td>
            <td>
                <?php
              echo $student["stdEmail"]
              ?>
            </td>
            <td>
                <?php
               echo $student["stdGAP"]
                ?>
            </td>
        </tr>
            <?php
        }
        ?>
        <tr>
            <td colspan ="2">Student number:</td>
            <td colspan ="3" > <?php echo count($students)?></td>
        </tr>
    </tbody>
    </table>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>