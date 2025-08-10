<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="">
        <meta name="description" content="">
        <title>Dashboard</title>
        <style></style>
        <link rel="stylesheet" href="dashbord/css/bootstrap.min.css">
        <link rel="stylesheet" href="dashbord/css/index.css">
        <link rel="stylesheet" href="dashbord/css/all.min.css">
        <link rel="stylesheet" href="dashbord/css/normalize.css">
        <link rel="icon" type="image/x-icon" href="dashbord/images/download.png">
    </head>
    <body>
        <div class='container text-center home-stats mt-5'>
            <h1 class="pt-8" style="font-weight: bold;">Welcome To Dashboard</h1>
            <div class='row' style="margin-top: 30px;">
                <div class='col-md-3 statP'>
                    <div class='stat st-members'>
                        Total Members
                        <span><a href='#'>300</a></span>
                    </div> 
                </div>
                <div class='col-md-3'>
                    <div class='stat st-pending'>
                        Pending Members
                        <span><a href='#'>17</a></span>
                    </div>
                </div>
                <div class='col-md-3'>
                    <div class='stat st-items'>
                        Total Items
                        <span><a href='#'>540</a></span>
                    </div>
                </div>
                <div class='col-md-3'>
                    <div class='stat st-comments'>
                        Total Comments
                        <span><a href='#'>1004</a></span>
                    </div>
                </div>
            </div>
        </div>

        <div class='container latest'>
            <div class='row'>
                <div class='col-sm-6'>
                    <div class='panel panel-default'>
                       <div class='panel-heading'>
                            <i class='fa fa-users'></i> Admin
                            <span class='toggle-info pull-right'>
                                <i class='fa fa-plus fa-lg'></i>
                            </span>
                        </div>
                        <div class='panel-body'>
                            <ul class='list-unstyled latest-users'>
                                <!-- admin -->
                        </div>
                    </div>
                </div>

                <div class='col-sm-6'>
                    <div class='panel panel-default'>
                        <div class='panel-heading'>
                            <i class='fa fa-tag'></i> client
                            <span class='toggle-info pull-right'>
                                <i class='fa fa-plus fa-lg'></i>
                            </span>
                        </div>
                        <div class='panel-body'>
                        <!-- client -->
                        </div>
                    </div>
                </div>
            </div>

            <div class='row py-5'>
                <div class='col-sm-6'>
                    <div class='panel panel-default'>
                       <div class='panel-heading'>
                            <i class="fa fa-comment"></i> review
                            <span class='toggle-info pull-right'>
                                <i class='fa fa-plus fa-lg'></i>
                            </span>
                        </div>
                        <div class='panel-body'>
                            <!-- review -->
                    </div>
                </div>
            </div>
    
        </div>
        <script src="dashbord/js/jquery-3.6.0.min.js"></script>
        <script src="dashbord/js/popper.min.js"></script>
        <script src="dashbord/js/bootstrap.min.js"></script>
        <script src="dashbord/js/index.js"></script>
    </body>
</html>