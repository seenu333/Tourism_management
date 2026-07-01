<?php
session_start();
include('../includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{   
    header('location:index.php');
}
else{
?>
<!DOCTYPE HTML>
<html>
<head>
<title>TMS | Admin Issue Status</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-2.1.4.min.js"></script>
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
</head>
<body>
   <div class="page-container">
   <div class="left-content">
       <div class="mother-grid-inner">
<?php include('includes/header.php');?>
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="dashboard.php">Home</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item active">Issue Status</li>
</ol>
<div class="inner-block">
    <div class="blank">
        <div class="blankpage-main">
            <h2>Issue Status</h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User Email</th>
                            <th>Issue</th>
                            <th>Description</th>
                            <th>Posted</th>
                            <th>Admin Remark</th>
                            <th>Remark Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
$sql = "SELECT * FROM tblissues ORDER BY PostingDate DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
    foreach($results as $result) {
?>
                        <tr>
                            <td><?php echo htmlentities($cnt);?></td>
                            <td><?php echo htmlentities($result->UserEmail);?></td>
                            <td><?php echo htmlentities($result->Issue);?></td>
                            <td><?php echo htmlentities($result->Description);?></td>
                            <td><?php echo htmlentities($result->PostingDate);?></td>
                            <td><?php echo htmlentities($result->AdminRemark);?></td>
                            <td><?php echo htmlentities($result->AdminremarkDate);?></td>
                            <td>
                                <a href="updateissue.php?iid=<?php echo htmlentities($result->id);?>" class="btn btn-primary btn-sm">Update</a>
                            </td>
                        </tr>
<?php
        $cnt++;
    }
} else {
?>
                        <tr>
                            <td colspan="8" class="text-center">No issues found.</td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include('includes/footer.php');?>
</div>
</div>
<?php include('includes/sidebarmenu.php');?>
<div class="clearfix"></div>
</div>
<script>
var toggle = true;
$('.sidebar-icon').click(function() {
    if (toggle) {
        $('.page-container').addClass('sidebar-collapsed').removeClass('sidebar-collapsed-back');
        $('#menu span').css({'position':'absolute'});
    } else {
        $('.page-container').removeClass('sidebar-collapsed').addClass('sidebar-collapsed-back');
        setTimeout(function() {
            $('#menu span').css({'position':'relative'});
        }, 400);
    }
    toggle = !toggle;
});
</script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
<?php } ?>
