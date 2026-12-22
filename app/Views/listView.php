<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <table border ="1" cellpadding="10">
<tr>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Phone Number</th>
    <th>Date of Birth</th>
    <th>Is Deleted</th>
</tr>
<?php foreach($data as $obj ):?>
    <tr>
        <td><?= esc($obj['firstName']??'null')?></td>
        <td><?= esc($obj['lastName']??'null')?></td>
        <td><?= esc($obj['email']??'null')?></td>
        <td><?= esc($obj['phoneNumber']??'null')?></td>
        <td><?= esc($obj['dateOfBirth']??'null')?></td>
        <td><?= esc($obj['is_deleted']??'null')?></td>
    </tr>
    <?php endforeach;?>
    </table>
</body>
</html>