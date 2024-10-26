<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fertilizer Recommendation</title>
    <link rel="stylesheet" href="assets/css/style2.css"> 
</head>
<body class="bg-white" id="top">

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
                <h2 class="text-info display-4 text-center">Fertilizer Recommendation</h2> <!-- Heading outside the card -->
                <div class="card text-white bg-gradient-success mb-3">
                    <form role="form" action="#" method="post">  

                        <div class="card-body text-dark">
                            <div class="form-row">
                                <div class="form-group">
                                    <input type='number' name='n' placeholder="Nitrogen Eg:37" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type='number' name='p' placeholder="Phosphorus Eg:0" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type='number' name='k' placeholder="Potassium Eg:0" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type='number' name='t' placeholder="Temperature Eg:26" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type='number' name='h' placeholder="Humidity Eg:52" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type='number' name='soilMoisture' placeholder="Soil Moisture Eg:38" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <select name="soil" class="form-control" required>
                                        <option value="">Select Soil Type</option>
                                        <option value="Sandy">Sandy</option>
                                        <option value="Loamy">Loamy</option>
                                        <option value="Black">Black</option>
                                        <option value="Red">Red</option>
                                        <option value="Clayey">Clayey</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select name="crop" class="form-control" required>
                                        <option value="">Select Crop</option>
                                        <option value="Maize">Maize</option>
                                        <option value="Sugarcane">Sugarcane</option>
                                        <option value="Cotton">Cotton</option>
                                        <option value="Tobacco">Tobacco</option>
                                        <option value="Paddy">Paddy</option>
                                        <option value="Barley">Barley</option>
                                        <option value="Wheat">Wheat</option>
                                        <option value="Millets">Millets</option>
                                        <option value="Oil seeds">Oil seeds</option>
                                        <option value="Pulses">Pulses</option>
                                        <option value="Ground Nuts">Ground Nuts</option>
                                    </select>
                                </div>
                            </div>
                        </div>
						<div class="card-header">
                            <span class="pull-right">
                                <button type="submit" name="Fert_Recommend" class="btn btn-warning btn-submit">SUBMIT</button>
                            </span>        
                        </div>
                    </form>
                </div>
                <div class="card text-white bg-gradient-success mb-3">
                    <div class="card-header">
                        <span class="text-success display-4">Result</span>                    
                    </div>

                    <div class="card-body">
                        <h4>
                        <?php 
                        if(isset($_POST['Fert_Recommend'])){
                            $n = trim($_POST['n']);
                            $p = trim($_POST['p']);
                            $k = trim($_POST['k']);
                            $t = trim($_POST['t']);
                            $h = trim($_POST['h']);
                            $sm = trim($_POST['soilMoisture']);
                            $soil = trim($_POST['soil']);
                            $crop = trim($_POST['crop']);

                            echo "Recommended Fertilizer is: ";

                            $command = escapeshellcmd("python ML/fertilizer_recommendation/fertilizer_recommendation.py $n $p $k $t $h $sm $soil $crop");
                            $output = shell_exec($command);
                            echo $output ? $output : "Error in generating recommendation.";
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
