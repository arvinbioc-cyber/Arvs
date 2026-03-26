<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Template</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        margin: 0;
        padding: 0;
      }

      img {
        width: 160px; 
        height: 160px; 
        border-radius: 50%;
        object-fit: cover; 
        display: block;
        margin: 0 auto 20px auto;
        border: 4px solid #4a90d9;
      }

      .main-container {
        display: flex;
        flex-direction: row;
        width: 100%;
        min-height: 100vh;
        background: #fff;
      }

      .cv-container1 {
        display: flex;
        flex-direction: column;
        background-color: #1a2333;
        padding: 30px 20px;
        width: 28%;
        min-width: 250px;
      }

      .name {
        text-align: center;
        margin-bottom: 6px;
      }

      .name p {
        font-size: 36px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
      }

      .prof .position {
        text-align: center;
        margin-bottom: 25px;
      }

      .position p {
        font-size: 18px;
        color: #4a90d9;
        letter-spacing: 0.5px;
        line-height: 1.4;
      }

      h2 {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid rgba(255,255,255,0.15);
      }

      .contact {
        margin-bottom: 22px;
      }

      .contact p{
        font-size: 17px;
        color: #ccd6f6;
        margin-bottom: 8px;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        line-height: 1.4;
      }

      .skills {
        margin-bottom: 22px;
      }

      .skills h2 {
        line-height: 1;
      }

      .skills ul {
        list-style: none;
        padding-left: 0;
      }

      .languages {
        margin-bottom: 22px;
      }

      .languages ul {
        list-style: none;
        padding-left: 0;
      }

      .hobbies {
        margin-bottom: 22px;
      }

      .hobbies ul {
        list-style: none;
        padding-left: 0;
      }

      .skills ul li,
      .languages ul li,
      .hobbies ul li {
        font-size: 17px;
        color: #ccd6f6;
        margin-bottom: 6px;
        padding-left: 16px;
        position: relative;
        line-height: 1.4;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      }

      .skills ul li::before,
      .languages ul li::before,
      .hobbies ul li::before {
        content: "○";
        position: absolute;
        left: 0;
        color: #4a90d9;
        font-size: 10px;
        top: 1px;
      }

      .cv-container2 {
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 35px 35px 35px 40px;
        flex: 1;
        background-color: #99a6bb;
        justify-content: space-around;
      }

      h3 {
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        font-size: 40px;
        font-weight: 800;
        color: #1a2333;
        text-transform: uppercase;
        letter-spacing: 2px;
        border-bottom: 2.5px solid #1a2333;
        padding-bottom: 6px;
        margin-bottom: 14px;
      }

      .prof-cont {
        text-align: justify;
      }

      .prof-cont p {
        display: flex;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 25px;
        padding-left: 18px;
      }

      .work-cont ul li {
        font-size: 25px;
        color: #444;
        margin-bottom: 5px;
        line-height: 1.6;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        padding-left: 15px;
        list-style-position: inside;
      }

      .education-cont p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 25px;
        color: #444;
        line-height: 1.75;
      }

     
      @media (max-width: 900px) {
        .main-container {
          flex-direction: column;
        }

        .cv-container1 {
          width: 100%;
          min-width: unset;
          padding: 28px 24px;
        }

        img {
          width: 130px;
          height: 130px;
        }

        .name p {
          font-size: 28px;
        }

        .position p {
          font-size: 16px;
        }

      
        .skills,
        .languages,
        .hobbies,
        .contact {
          display: inline-block;
          width: 48%;
          vertical-align: top;
          margin-right: 2%;
        }

        .cv-container2 {
          padding: 28px 24px;
        }

        h3 {
          font-size: 28px;
        }

        .prof-cont p,
        .work-cont ul li,
        .education-cont p {
          font-size: 18px;
        }
      }

   
      @media (max-width: 600px) {
        .main-container {
          flex-direction: column;
        }

        .cv-container1 {
          width: 100%;
          min-width: unset;
          padding: 24px 18px;
        }

        img {
          width: 110px;
          height: 110px;
          margin-bottom: 14px;
        }

        .name p {
          font-size: 22px;
        }

        .position p {
          font-size: 14px;
        }

        h2 {
          font-size: 14px;
          letter-spacing: 1px;
        }

        .contact p,
        .skills ul li,
        .languages ul li,
        .hobbies ul li {
          font-size: 14px;
        }

        
        .skills,
        .languages,
        .hobbies,
        .contact {
          display: block;
          width: 100%;
          margin-right: 0;
          margin-bottom: 18px;
        }

        .cv-container2 {
          padding: 22px 16px;
          gap: 18px;
        }

        h3 {
          font-size: 20px;
          letter-spacing: 1px;
        }

        .prof-cont p,
        .work-cont ul li,
        .education-cont p {
          font-size: 15px;
          padding-left: 10px;
        }

        .prof-cont p {
          display: block; 
        }

        .work-cont ul li {
          padding-left: 10px;
        }
      }

      
      @media (max-width: 380px) {
        .name p {
          font-size: 19px;
        }

        h3 {
          font-size: 17px;
        }

        .prof-cont p,
        .work-cont ul li,
        .education-cont p {
          font-size: 13px;
        }
      }
    </style>
</head>
<body>
   <?php
    $picture = $_GET['fileToUpload'];
    $name = $_GET['name'];
    $position = $_GET['position'];
    $phone = $_GET['phone'];    
    $email = $_GET['email'];
    $location = $_GET['location'];
    $skills = $_GET['skills'];
    $languages = $_GET['languages'];
    $hobbies = $_GET['hobbies'];
    $profile = $_GET['profile'];
    $work = $_GET['work'];
    $education = $_GET['education'];

    echo "<div class='main-container'>";

    echo "<div class='cv-container1'>";
    echo "<div class='pic'>";
    echo "<img src='$picture' alt='Profile Picture'>";
    echo "</div>";

    echo "<div class='prof'>";
        echo "<div class='name'>";
        echo "<p>$name</p>";
        echo "</div>";
        
        echo "<div class='position'>";
        echo "<p>$position</p>";
        echo "</div>";
    echo "</div>";

    echo "<div class='contact'>";
    echo "<h2>Contact</h2>";
    echo "<p> 📞 Phone: $phone</p>";
    echo "<p> ✉️ Email: $email</p>";
    echo "<p> 📍 Location: $location</p>";
    echo "</div>";

    echo "<div class='skills'>";
    echo "<h2>Skills:</h2>";

    $skillsArray = explode(",", $skills);

    echo "<ul>";
    foreach ($skillsArray as $skills) {
    echo "<li>" . trim($skills) . "</li>";
    }
    echo "</ul>";
    echo "</div>";

    echo "<div class='languages'>";
    echo "<h2>Languages:</h2>";

    $languagesArray = explode(",", $languages);

    echo "<ul>";
    foreach ($languagesArray as $languages) {
    echo "<li>" . trim($languages) . "</li>";
    }
    echo "</ul>";
    echo "</div>";

    echo "<div class='hobbies'>";
    echo "<h2>Hobbies:</h2>";

    $hobbiesArray = explode(",", $hobbies);
    echo "<ul>";
    foreach ($hobbiesArray as $hobbies) {
    echo "<li>" . trim($hobbies) . "</li>";
    }
    echo "</ul>";
    echo "</div>";
    echo "</div>";


    echo "<div class='cv-container2'>";

    echo "<div class='prof-cont'>";
    echo "<h3>Profile</h3>";
    echo "<p>$profile</p>";
    echo "</div>";

    
    echo "<div class='work-cont'>";
    echo "<h3>Work Experience</h3>";

    $workArray = explode(",", $work);
    echo "<ul>";
    foreach ($workArray as $workItem) {
        echo "<li>" . trim($workItem) . "</li>";
    }
    echo "</ul>";
    echo "</div>";

    echo "<div class='education-cont'>";
    echo "<h3>Education</h3>";
    echo "<p>$education</p>";
    echo "</div>";

    echo "</div>";


    echo "</div>";


    ?>
</body>
</html>