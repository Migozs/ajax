<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div>
        <h2>Student Management System</h2>

        <div id="message"></div>

        <div id="box">
            <input type="hidden" id="id">
            <input type="text" id="name" placeholder="Full Name"><br>
            <input type="email" id="email" placeholder="Email Address"><br>
            <select id="course">
                <option value="">Select Course</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Information Technology">Information Technology</option>
                <option value="Engineering">Engineering</option>
            </select><br>
            <select id="year">
                <option value="">Select Year</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
                <option value="5">5th Year</option>
            </select><br>
            <button id="saveBtn">Save Student</button>
            <button id="updateBtn">Update Student</button>
            <button id="cancelBtn">Cancel</button>
        </div>

        <input type="text" id="searchBox" placeholder="Search...">

        <div>
            <button id="showBtn">Show</button>
            <button id="hideBtn">Hide</button>
            <button id="fadeOutBtn">Fade Out</button>
            <button id="fadeInBtn">Fade In</button>
            <button id="toggleBtn">Toggle</button>
        </div>

        <div id="loading">Loading...</div>
        <div id="result"></div>
    </div>

    <script>
        $(document).ready(function() {
            loadStudents();

            $("#showBtn").click(function() { $("#result").show(); });
            $("#hideBtn").click(function() { $("#result").hide(); });
            $("#fadeOutBtn").click(function() { $("#result").fadeOut(); });
            $("#fadeInBtn").click(function() { $("#result").fadeIn(); });
            $("#toggleBtn").click(function() { $("#result").toggle(); });

            $("#box").mouseenter(function() { $(this).css("background", "lightgray"); });
            $("#box").mouseleave(function() { $(this).css("background", "white"); });

            function loadStudents() {
                $("#loading").show();
                $.ajax({
                    url: "retrieve.php",
                    type: "GET",
                    success: function(data) {
                        $("#loading").hide();
                        $("#result").html(data);
                    }
                });
            }

            $("#saveBtn").click(function() {
                let name = $("#name").val();
                let email = $("#email").val();
                let course = $("#course").val();
                let year = $("#year").val();

                $.ajax({
                    url: "insert.php",
                    type: "POST",
                    data: { name: name, email: email, course: course, year: year },
                    success: function(response) {
                        alert(response);
                        clearForm();
                        loadStudents();
                    }
                });
            });

            window.editData = function(id, name, email, course, year) {
                $("#id").val(id);
                $("#name").val(name);
                $("#email").val(email);
                $("#course").val(course);
                $("#year").val(year);
                $("#saveBtn").hide();
                $("#updateBtn, #cancelBtn").show();
            };

            $("#updateBtn").click(function() {
                let id = $("#id").val();
                let name = $("#name").val();
                let email = $("#email").val();
                let course = $("#course").val();
                let year = $("#year").val();

                $.ajax({
                    url: "update.php",
                    type: "POST",
                    data: { id: id, name: name, email: email, course: course, year: year },
                    success: function(response) {
                        alert(response);
                        clearForm();
                        loadStudents();
                    }
                });
            });

            window.deleteData = function(id) {
                if (confirm("Are you sure?")) {
                    $.ajax({
                        url: "delete.php",
                        type: "POST",
                        data: { id: id },
                        success: function(response) {
                            alert(response);
                            loadStudents();
                        }
                    });
                }0
            };

            $("#searchBox").keyup(function() {
                let keyword = $(this).val();
                if (keyword.length > 0) {
                    $.ajax({
                        url: "search.php",
                        type: "POST",
                        data: { keyword: keyword },
                        success: function(data) { $("#result").html(data); }
                    });
                } else {
                    loadStudents();
                }
            });

            $("#cancelBtn").click(function() { clearForm(); });

            function clearForm() {
                $("#id, #name, #email, #course, #year").val("");
                $("#saveBtn").show();
                $("#updateBtn, #cancelBtn").hide();
            }
        });
    </script>
</body>
</html>