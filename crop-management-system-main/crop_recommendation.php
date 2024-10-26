<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="assets/css/style2.css"> 
</head>

<body class="bg-light" id="top">

<section class="section section-shaped section-lg">
    <div class="shape shape-style-1 shape-primary">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="container-fluid">
        <div class="row row-content">
            <div class="col-md-12 mb-3">
                <h3 class="text-info text-center">CROP RECOMMENDATION</h3> <!-- Moved heading outside -->
                
                <div class="card text-dark bg-gradient-light mb-3">
                    <form role="form" action="#" method="post">  
                        <div class="card-body">
                            <div class="form-group input-box">
                                <label for="n">Nitrogen</label>
                                <input type='number' name='n' id="n" placeholder="Eg: 90" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="p">Phosphorus</label>
                                <input type='number' name='p' id="p" placeholder="Eg: 42" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="k">Potassium</label>
                                <input type='number' name='k' id="k" placeholder="Eg: 43" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="t">Temperature</label>
                                <input type='number' name='t' id="t" step=0.01 placeholder="Eg: 21" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="h">Humidity</label>
                                <input type='number' name='h' id="h" step=0.01 placeholder="Eg: 82" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="ph">pH</label>
                                <input type='number' name='ph' id="ph" step=0.01 placeholder="Eg: 6.5" required class="form-control">
                            </div>
                            <div class="form-group input-box">
                                <label for="r">Rainfall</label>
                                <input type='number' name='r' id="r" step=0.01 placeholder="Eg: 203" required class="form-control">
                            </div>
                            <div>
                                <button type="submit" value="Recommend" name="Crop_Recommend" class="btn btn-warning btn-submit mb-3">SUBMIT</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card text-dark bg-gradient-light mb-3">
                    <div class="card-header">
                        <h3 class="text-success">Result</h3>
                    </div>
                    <div class="card-body">
                        <h4>
                            <?php 
                            if(isset($_POST['Crop_Recommend'])){
                                // Retrieve form values
                                $n = trim($_POST['n']);
                                $p = trim($_POST['p']);
                                $k = trim($_POST['k']);
                                $t = trim($_POST['t']);
                                $h = trim($_POST['h']);
                                $ph = trim($_POST['ph']);
                                $r = trim($_POST['r']);

                                // Output the recommended crop
                                echo "Recommended Crop is: ";

                                // Prepare command for Python script
                                $command = escapeshellcmd("python ML/crop_recommendation/recommend.py $n $p $k $t $h $ph $r");
                                // Capture output
                                $output = shell_exec($command);
                                echo $output;					
                            }
                            ?>
                        </h4>
                    </div>
                </div>
            </div>  
        </div>
    </div>
</section>

</body>
</html>
