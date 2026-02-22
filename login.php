 <!DOCTYPE html>
<html  xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Multifactor Authentication System</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo1.png" rel="icon">
  <link href="assets/img/logo1.png." rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/reset.css" rel="stylesheet">

    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            grid-template-rows: repeat(3, 100px);
            gap: 10px;
        }
        .grid div {
            width: 100px;
            height: 100px;
            background-color: #e0e0e0;
            border: 2px solid #333;
            cursor: pointer;
            text-align: center;
            line-height: 100px;
            font-size: 20px;
        }
        .grid div.selected {
            background-color: #4CAF50;
        }
    </style>
<body>

  <!-- ======= Top Bar ======= -->
  -- ======= Top Bar ======= -->
  <div id="topbar" class=" align-items-center fixed-top">
   
      <div class="text-center pt-2 text-uppercase">
        <i class=""></i> Multifactor Authentication System
      </div>
      
  </div>

  <main id="main">


    <section class="inner-page">
      <div class="container">
           <div class="row">
            <div class="col-lg-4"></div>
            <div class="col-lg-4">
            <!-- start signin modal -->
            <div class="rounded mt-5">
              <div class="modal-dialog modal-md">
                <div class="modal-content p-5" style="border: 1px #ccc solid ">
                  <div class="">
                    <div class="text-center"><h2>Sign In</h2> <img src="assets/img/logo1.png" alt="image" width="60" height="40"></div><hr>
                  </div>
                  <div class="modal-body">
                    <div class="form">
                    <form id="form-data" action="" method="post" enctype="multipart/form-data">
                        <div id="msg"></div>
                        <div class="form-group">
                          <label for="username" class=" mt-2">username:</label>
                          <input type="text" class="form-control-cyber error_field" placeholder="Student ID" id="username" name="username">
                          <label for="error" class="text-danger" id="username_info" style="display: none;"></label>
                        </div>
                        <div class="form-group">
                          <label for="password" class=" mt-2">password:</label>
                          <input type="password" class="form-control-cyber error_field" placeholder="password" id="password" name="password">
                          <label for="error" class="text-danger" id="password_info" style="display: none;"></label>
                        </div>
                        <div class="form-group" style="margin-top: 28px;">
                          <button type="button" class="btn btn-default py-1" id="signi_in" name="signi_in">Login</button>
                        </div>

                  </form>
                   </div>
                  </div>

                </div>
              </div>
            </div>
            <!-- modal end -->
</div>
<div class="col-lg-4"></div>

        
      </div>
    </section>


      <div class="modal rounded" id="secA1"   >
          <div class="modal-dialog modal-md">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5>Security Questions</h5>
                      <a href="logout.php" class="btn btn-danger">&times;</a>
                  </div>
                  <div class="modal-body">
                      <p>Please enter answer to the security questions you provided to prove your identity.</p>
                      <form id="form-data" action="" method="post">
                          <div id="secMsg"></div>

                          <div class="form-group">
                                  <select  class="form-control-cyber error_field"  id="quesA1" name="quesA1">
                                  <option value="default">-select question 1-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 1 answer" id="ansA1" name="ansA1">
                              <label for="error" class="text-danger" id="ansA1_info" style="display: none;"></label>
                          </div>
                          <div class="form-group">
                              <br>
                               <select  class="form-control-cyber error_field"  id="quesA2" name="quesA2">
                                  <option value="default">-select question 2-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 2 answer" id="ansA2" name="ansA2">
                              <label for="error" class="text-danger" id="ansA2_info" style="display: none;"></label>
                          </div>
                          <div class="form-group">
                              <br>
                              <select  class="form-control-cyber error_field"  id="quesA3" name="quesA3">
                                  <option value="default">-select question 3-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 3 answer" id="ansA3" name="ansA3">
                              <label for="error" class="text-danger" id="ansA3_info" style="display: none;"></label>
                          </div>

                      </form>
                  </div>
                  <div class="modal-footer">
                      <div class="text-primary">Forgotten the answer? Try another option <a href="javascript:void(0);" onclick="toGrppass()">click here</a></div>
                      <button class="btn btn-primary" id="savesecA1">Submit</button>
                  </div>
              </div>
          </div>
      </div>

      <div class="modal rounded" id="grppass1">
          <div class="modal-dialog modal-md">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5>Graphical Password Security.</h5>
                  </div>
                  <div class="modal-body">
                      <small>Pardon the interuption, but we need you to select different images (pattern) as part of security
                          <br>
                          Please select the pattern chosed when registration.

                      </small>
                      <div class="text-center mt-4">
                          <form method="POST" action="" id="formPass">
                              <div class="grid" id="patternGrid">
                                  <div data-value="1"><img src="assets/img/pat1.png" alt="pattern" width="100px"></div>
                                  <div data-value="2"><img src="assets/img/pat2.png" alt="pattern" width="100px"></div>
                                  <div data-value="3"><img src="assets/img/pat3.png" alt="pattern" width="100px"></div>
                                  <div data-value="4"><img src="assets/img/pat4.png" alt="pattern" width="100px"></div>
                                  <div data-value="5"><img src="assets/img/pat5.png" alt="pattern" width="100px"></div>
                                  <div data-value="6"><img src="assets/img/pat6.png" alt="pattern" width="100px"></div>
                                  <div data-value="7"><img src="assets/img/pat7.png" alt="pattern" width="100px"></div>
                                  <div data-value="8"><img src="assets/img/pat8.png" alt="pattern" width="100px"></div>
                                  <div data-value="9"><img src="assets/img/pat9.png" alt="pattern" width="100px"></div>
                              </div>
                              <input type="hidden" name="pattern" id="patternInput">

                      </div>


                  </div>
                  <div class="modal-footer">
<!--                      <div class="text-primary">Forgotten the answer? Try another option <a onclick="tosecq()" href="javascript:void(0)" >click here</a></div>-->
                      <button class="btn btn-primary" type="submit" id="submit">Submit</button>

                      </form>

                  </div>
              </div>
          </div>
      </div>


      <br>
  </main><!-- End #main -->




<?php include("includes/footer.php"); ?>

<script>

 let toGrppass = (()=>{
     // alert();
     $("#secA1").modal('hide');

     $("#grppass1").modal({backdrop: 'static'});
     $("#grppass1").modal('show');
 });
 let toSecq = (()=>{
alert();
     $("#secA1").modal({backdrop: 'static'});
     $("#secA1").modal('show');
     $("#grppass1").modal('hide');
 });
 let getSecQuest = (()=>{

     $.ajax({
         url: "process.php",
         type: "POST",
         data: 'page=get_secquest',
         success: function(result) {
             $("#ques1,#ques2,#ques3,#quesA1,#quesA2,#quesA3").append(result);
         }
     });

 });getSecQuest();

  $("#signi_in").click(()=>{
    var valid = true;

    $("#username").removeClass("error-field");
    $("#password").removeClass("error-field");


    let username = $("#username").val();
    let password = $("#password").val();


    let regx_email = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,6})+$/;

    if (username.trim() == "") {
        $("#username_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#username").addClass("error-field");
        valid = false;

    }

    if (password.trim() == "") {
        $("#password_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#password").addClass("error-field");
        valid = false;

    }

    if (valid == false) {
        $(".error-field").css({
            'border-width': '1px',
            'border-style': 'solid',
            'border-color': 'red'
        }).first().focus();
        valid = false;

    } else {
        $.ajax({
              url: "process.php",
              type: "POST",
              data: 'page=login' + '&username=' + username + '&password=' + password,
              success: function(result) {
                  if (result == 'success'){
                      $("#secA1").modal({backdrop: 'static'});
                      $("#secA1").modal('show');
                  }else{
                      $("#msg").html(result).fadeIn().fadeOut(10000);
                  }

              }
          });
        }
    });


 $("#savesecA1").click(()=>{
     var valid = true;

     $("#ansA1").removeClass("error-field");
     $("#ansA2").removeClass("error-field");
     $("#ansA3").removeClass("error-field");


     let ansA1 = $("#ansA1").val();
     let ansA2 = $("#ansA2").val();
     let ansA3 = $("#ansA3").val();


     if (ansA1.trim() == "") {
         $("#ansA1_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
         $("#ansA1").addClass("error-field");
         valid = false;
     }if (ansA2.trim() == "") {
         $("#ansA2_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
         $("#ansA2").addClass("error-field");
         valid = false;
     }
     if (ansA3.trim() == "") {
         $("#ansA3_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
         $("#ansA3").addClass("error-field");
         valid = false;
     }
     if (valid == false) {
         $(".error-field").css({
             'border-width': '1px',
             'border-style': 'solid',
             'border-color': 'red'
         }).first().focus();
         valid = false;

     } else {

         $.ajax({
             url: "process.php",
             type: "POST",
             data: 'page=secquest' + '&ansA1=' + ansA1 + '&ansA2=' + ansA2  + '&ansA3=' + ansA3,
             success: function(result) {
                    if (result == "success"){
                        window.location.href="dashboard.php";
                    }
                 if(result == 'incorrect'){
                     swal({
                         title: 'incorrect',
                         text: 'incorrect answer, try again!',
                         icon: 'error'

                     });
                 }

             }
         });
     }
 });

 const gridItems = document.querySelectorAll('.grid div');
 let pattern = [];

 gridItems.forEach(item => {
     item.addEventListener('click', function() {
         if (!this.classList.contains('selected')) {
             this.classList.add('selected');
             pattern.push(this.getAttribute('data-value'));
         }
     });
 });

 document.querySelector('#formPass').addEventListener('submit', function(event) {
     event.preventDefault();
     if (pattern.length >= 3) {
         let patternval = pattern.join(',');
         $.ajax({

             url: "process.php",
             type: "POST",
             data: 'page=grppass' + '&patternval=' + patternval,
             success: function(result) {                     //alert(result);
                 if (result == "success"){
                     window.location.href="dashboard.php";
                 }if(result == 'incorrect'){
                     swal({
                         title: 'incorrect',
                         text: 'incorrect answer, try again!',
                         icon: 'error'

                     });
                 }
             }
         });
     } else {
         alert("Please select atleast 3 pattern.");
     }
 });

</script>