<?php

if(isset($_POST['mode']) && $_POST['mode']=="true"){

	if(isset($_POST['action']) && $_POST['action']=="checkmobile"){
          $errors = array(); //To store errors
          $form_data = array(); //Pass back the data to `form.php`
          if (!empty($errors)) { //If errors in validation
          $form_data['success'] = false;
          $form_data['errors']  = $errors;
          }
          else { //If not, process the form, and return true on success
          if (isset($_POST['ddl_lesson'])) {            
            echo $ddl_lesson=$_POST['ddl_lesson'];          
          }

          $form_data['success'] = true;
          $form_data['posted'] = 'Data Was Posted Successfully';
        
        }


        //Return the data back to form.php
        echo json_encode($form_data);

    }
}
?>
