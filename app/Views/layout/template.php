    <!--******************* Head start ********************-->
	<?php
    if($view != 'register' && $view != 'login'){ 
    echo view('layout/header');
    }
    ?>
    <!--******************* Head end ********************-->
		 
		<!--********************************** Content body start ***********************************-->
        <?php echo view($view); ?>
        <!--********************************** Content body end ***********************************-->

<!--******************* Footer start ********************-->

<?php 
if($view != 'register' && $view != 'login' && $view != 'itr_forms/form_16' ){
echo view('layout/footer');
}
?>

<!--******************* Footer end ********************-->