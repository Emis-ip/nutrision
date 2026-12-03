

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main1">
        <div class="container1">
            <div class="T">
                 <p class="clock"><span id="span"></span></p>
            </div>
            <div class="D">
                <div id="date">
                    <p><?php echo date("l"); ?></p>
                </div>
            </div>
            <div class="D1">
                <div class="date1">
                    <?php echo date("Y/m/d"); ?>
                </div>
            </div>
            <button class="prof"> Profile</button>
              
            <button class="bf">Records</button>
            
            <button class="prog">Progress</button>

            <button class="rec">Recepies</button>
            
        </div>

        <div class="container3">
            <div class="setting">
                <button src="gear.png">set</button>
            </div>
            <div class="circle">

            </div>

            <div class="buttons">
                <button>LOG</button>
                <button>LOG</button>
            </div>
            <div class="water">
                    
            </div>
        </div>
    </div>
    <script src="data.js"></script>

  
</body>
</html>