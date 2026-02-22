<?php include('includes/if_login.php'); ?>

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
  <link href="assets/img/logo1.png" rel="apple-touch-icon">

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

  <div id="topbar" class=" align-items-center fixed-top">
   
      <div class="text-center pt-2 text-uppercase">
        <i class=""></i> Multifactor Authentication System
      </div>
      
  </div>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

      <a href="index.html" class="logo me-auto"><img src="assets/img/logo1.png" alt=""> MFA</a>
    
      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto " href="index.php"> Home</a></li>
            <li><a class="nav-link " href="login.php" style=" border-radius: 4px;  line-height: 1;  color: #fff;  background: #170a7d ;">Login</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
    </div>
  </header><!-- End Header -->

  <main id="main">

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2 class="text-uppercase">add student</h2>
          <ol>
            <li><a href="index.php">Home</a></li>
            <li>Add Student</li>
          </ol>
        </div>

      </div>
      
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
      
      <div class="container">
        
          <fieldset class="scheduler-border">
            <legend class="scheduler-border">Add Student:</legend>
             
            <form id="form-data" action="" method="post" enctype="multipart/form-data">
              <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="studentId" class=" mt-2">Student ID:</label>
                  <input type="text" class="form-control-cyber error_field" placeholder="Student ID" id="studentId" name="studentId">
                  <label for="error" class="text-danger" id="studentId_info" style="display: none;"></label>
                </div>
                <div class="form-group">
                  <label for="surname" class=" mt-2">Surname:</label>
                  <input type="text" class="form-control-cyber error_field" placeholder="surname" id="surname" name="surname">
                  <label for="error" class="text-danger" id="surname_info" style="display: none;"></label>
                </div>
                <div class="form-group">
                  <label for="othername" class=" mt-2">Othername:</label>
                  <input type="text" class="form-control-cyber error_field" placeholder="othername" id="othername" name="othername">
                  <label for="error" class="text-danger" id="othername_info" style="display: none;"></label>
                </div>
                <div class="form-group">
                  <label for="email" class=" mt-2">Email:</label>
                  <input type="email" class="form-control-cyber error_field" placeholder="email" id="email" name="email">
                  <label for="error" class="text-danger" id="email_info" style="display: none;"></label>
                </div>
                
              </div>
              
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="gender" class=" mt-2">Gender:</label>
                  <select  class="form-control-cyber error_field"  id="gender" name="gender">
                    <option value="default">-select gender-</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                  <label for="error" class="text-danger" id="gender_info" style="display: none;"></label>
                </div>
                <div class="form-group">
                  <label for="contact" class=" mt-2">Contact:</label>
                  <input type="tel" class="form-control-cyber error_field" placeholder="contact" id="contact" name="contact">
                  <label for="error" class="text-danger" id="contact_info" style="display: none;"></label>
                </div>
                <div class="form-group">
                  <label for="role" class=" mt-2">Level:</label>
                  <select  class="form-control-cyber error_field"  id="level" name="level">
                    <option value="default">-select level-</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="300">300</option>
                    <option value="400">400</option>
                    <option value="500">500</option>
                    <option value="600">600</option>
                  </select>
                  <label for="error" class="text-danger" id="level_info" style="display: none;"></label>
                </div>
                <div class="form-group" style="margin-top: 28px;">
                  <button type="button" class="btn btn-default py-1" id="reg-user" name="reg-user">Add</button>
                </div>							
              </div>
           
            </div>
          </form>  
        </fieldset>

        
      </div>
    </section>

      <div class="modal rounded" id="sec1"   >
          <div class="modal-dialog modal-md">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5>Security Questions.</h5>
                  </div>
                  <div class="modal-body">
                      <p>Pardon the interuption, but we need you to select three new security questions and enter any answer of your choice.
                          <br>
                          Please you <b>must answer 3 different security questions</b> below.

                      </p>
                      <form id="form-data" action="" method="post">
                          <div class="form-group">
                              <select  class="form-control-cyber error_field"  id="ques1" name="ques1">
                                  <option value="default">-select question 1-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 1 answer" id="ans1" name="ans1">
                              <label for="error" class="text-danger" id="ans1_info" style="display: none;"></label>
                          </div>
                          <div class="form-group">
                              <br>
                              <select  class="form-control-cyber error_field"  id="ques2" name="ques2">
                                  <option value="default">-select question 2-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 2 answer" id="ans2" name="ans2">
                              <label for="error" class="text-danger" id="ans2_info" style="display: none;"></label>
                          </div>
                          <div class="form-group">
                              <br>
                              <select  class="form-control-cyber error_field"  id="ques3" name="ques3">
                                  <option value="default">-select question 3-</option>

                              </select>
                              <br>
                              <input type="text" class="form-control-cyber error_field" placeholder="enter question 3 answer" id="ans3" name="ans3">
                              <label for="error" class="text-danger" id="ans3_info" style="display: none;"></label>
                          </div>

                      </form>
                  </div>
                  <div class="modal-footer">
                      <button class="btn btn-primary" id="savesec1">Submit</button>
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
                          Please you <b>must select atleast 3 different pattern</b> below.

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
                      <button class="btn btn-primary" type="submit" id="submit">Submit</button>

                      </form>

                  </div>
              </div>
          </div>
      </div>



  </main><!-- End #main -->



<?php include("includes/footer.php"); ?>

<script>
    $(document).ready(()=>{

        // $("#grppass1").modal({backdrop: 'static'});
        // $("#grppass1").modal('show');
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

  $("#reg-user").click(()=>{
    var valid = true;

    $("#surname").removeClass("error-field");
    $("#othername").removeClass("error-field");
    $("#contact").removeClass("error-field");
    $("#email").removeClass("error-field");
    $("#gender").removeClass("error-field");
    $("#level").removeClass("error-field");
    
    let studentId = $("#studentId").val();
    let surname = $("#surname").val();
    let othername = $("#othername").val();
    let level = $("#level").val();
    let contact = $("#contact").val();
    let email = $("#email").val();
    let gender = $("#gender").val();
   
    

    let regx_email = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,6})+$/;
    let regx_alphabet = /^[A-Za-z ',.]*$/;
    let regx_tel = /^(?:0[789][0-9]{9})$/;

    if (studentId.trim() == "") {
        $("#studentId_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#studentId").addClass("error-field");
        valid = false;
    }if (surname.trim() == "") {
        $("#surname_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#surname").addClass("error-field");
        valid = false;
    }
    else if (!regx_alphabet.test(surname)) {
        $("#surname_info").html('Invalid student id!').show().fadeIn().fadeOut(5000);
        $("#surname").addClass("error-field");
        valid = false;
    }

    if (othername.trim() == "") {
        $("#othername_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#othername").addClass("error-field");
        valid = false;
    }
    else if (!regx_alphabet.test(othername)) {
        $("#othername_info").html('only alphabets are allow!').show().fadeIn().fadeOut(5000);
        $("#othername").addClass("error-field");
        valid = false;
    }
    if (level.trim() == "default") {
        $("#level_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#level").addClass("error-field");
        valid = false;
    }
    
    if (contact.trim() == "") {
        $("#contact_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#contact").addClass("error-field");
        valid = false;

    }
    else if (!regx_tel.test(contact)) {
        $("#contact_info").html('invalid phone number!').show().fadeIn().fadeOut(5000);
        $("#contact").addClass("error-field");
        valid = false;

    }
    if (email.trim() == "") {
        $("#email_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#email").addClass("error-field");
        valid = false;
    }
    else if (!regx_email.test(email)) {
        $("#email_info").html('invalid email!').show().fadeIn().fadeOut(5000);
        $("#email").addClass("error-field");
        valid = false;

    }
    if (gender.trim() == "default") {
        $("#gender_info").html('this field is required!').show().fadeIn().fadeOut(5000);
        $("#gender").addClass("error-field");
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
        data: 'page=add_user' + '&studentId=' + studentId + '&surname=' + surname + '&othername=' + othername + '&email=' + email + '&gender=' + gender + '&contact=' + contact + '&level=' + level,
        success: function(result) {
          if(result == 'success'){
              $("#sec1").modal({backdrop: 'static'});
              $("#sec1").modal('show');
          }
          else if (result == 'failed') {
            swal({
                title: 'failed',
                text: 'failed to register, please try again!',
                icon: 'error'

            });

          }
          else if (result == 'exist') {
            swal({
                title: 'exist',
                text: 'failed to register, user record exist!',
                icon: 'error'

            });
          }
        }
      });
    }
    });

  $("#savesec1").click(()=>{
      var valid = true;

      $("#ans1").removeClass("error-field");
      $("#ans2").removeClass("error-field");
      $("#ans3").removeClass("error-field");


      let ques1 = $("#ques1").val();
      let ans1 = $("#ans1").val();
      let ques2 = $("#ques2").val();
      let ans2 = $("#ans2").val();
      let ques3 = $("#ques3").val();
      let ans3 = $("#ans3").val();


      if (ques1.trim() == "default" || ans1.trim() == "") {
          $("#ans1_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
          $("#ans1").addClass("error-field");
          valid = false;
      }if (ques2.trim() == "default" || ans2.trim() == "") {
          $("#ans2_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
          $("#ans2").addClass("error-field");
          valid = false;
      }
      if (ques3.trim() == "default" || ans3.trim() == "") {
          $("#ans3_info").html('please enter the security question and answer').show().fadeIn().fadeOut(5000);
          $("#ans3").addClass("error-field");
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
              data: 'page=add_secquest' + '&ques1=' + ques1 + '&ans1=' + ans1 + '&ques2=' + ques2 + '&ans2=' + ans2 + '&ques3=' + ques3 + '&ans3=' + ans3,
              success: function(result) {                     alert(result);
                 if (result == "success"){

                     $("#grppass1").modal({backdrop: 'static'});
                     $("#grppass1").modal('show');
                     // swal({
                     //     title: 'success',
                     //     text: 'user registered successful!',
                     //     icon: 'success'
                     // });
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
            // alert(patternval);
            $.ajax({

                url: "process.php",
                type: "POST",
                data: 'page=add_grppass' + '&patternval=' + patternval,
                success: function(result) {                     //alert(result);
                    if (result == "success"){
                        window.location.href='login.php';
                    }
                }
            });
        } else {
            alert("Please select atleast 3 pattern.");
        }
    });

</script>