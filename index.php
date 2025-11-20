<?php
include "calendar.php";
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My calendar</title>
    <meta name="description" content="A simple calendar application">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <a href='/google-calendar'><h1>My Course Calendar Project</h1></a>
        
        <!-- notifier -->
        <div id="notifier-box">
            <div id="notifier">
            <div class="result">All Systems are working fine!</div>
            <div class="closer" onclick="closeMe(this)">✖</div>
        </div>
        </div>
    </header>

    <!-- clock -->
    <div class="clock-container">
        <div id="clock"></div>
    </div>

    <!-- calendar section -->
     <div class="calendar">
        <div class="nav-btns-container">
            <button class="nav-btn" onclick="changeMonth(-1)">⏮</button>
            <h2 id="monthYear"></h2>
            <button class="nav-btn" onclick="changeMonth(+1)">⏭</button>
        </div>

        <div class="calendar-grid" id="calendar"></div>
     </div>

     <!-- Modal for Add/Edit/Delete Appointment -->
      <div class="modal" id="eventModal">
        <div class="modal-content">

      <div id="eventSelectorWrapper">
        <label for="eventSelector">
            <strong>Select Event:</strong>
        </label>
        <select name="" id="eventSelector" onchange="handleEventSelection(this.value)">
            <option value="" disabled selected>Choose Event...</option>
        </select>
      </div>

      <!-- Main Form -->
       <form id="eventForm" method="POST">
        <input type="hidden" name="action" value="add" id="formAction">
        <input type="hidden" name="event_id" id="eventId">

        <label for="courseName">Course Title:</label>
        <input type="text" name="course_name" id="courseName" required>

        <label for="instructorName">Instructor Name:</label>
        <input type="text" name="instructor_name" id="instructorName" required>

    <div class="date-time">

        <div class="half">
        <label for="startDate"> Start Date:</label>
        <input type="date" name="start_date" id="startDate" required>
        </div>

        <div class='half'>
        <label for="endDate"> End Date:</label>
        <input type="date" name="end_date" id="endDate" required>
        </div>
    </div>
    <div class="date-time">

        <div class='half'> 
        <label for="startTime"> Start Time:</label>
        <input type="time" name="start_time" id="startTime" required>
        </div>

        <div class='half'>
        <label for="endTime"> End Time:</label>
        <input type="time" name="end_time" id="endTime" required>
        </div>
    </div>

        <button type="submit">📥 Save</button>
       </form>

       <!-- Delete Form -->
        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this?')">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="event_id" id="deleteEventId">
            <button type="submit" class="submit-btn">🚮 Delete</button>
        </form>

        <!-- cancel -->
         <button type="button" class="submit=btn" onclick="closeModal()">❌ Cancel</button>

      </div>
    </div>

    <script>
        const events = <?= json_encode($eventsFromDB, JSON_UNESCAPED_UNICODE); ?>;
        const errMsg = <?= json_encode($errorMsg, JSON_UNESCAPED_UNICODE); ?>;
        const successMsg = <?= json_encode($successMsg, JSON_UNESCAPED_UNICODE); ?>;
        const notifier = document.getElementById('notifier');
        const result = document.querySelector('.result');
        
        // alert(errMsg + ', '+ successMsg);
        if(errMsg || successMsg){
        notifier.style.display = 'flex';    
        result.textContent = errMsg || successMsg;

        setTimeout(()=>{
        notifier.style.display = 'none';    
        }, 2500);
        }else{
        notifier.style.display = 'none';
        }
    </script>
    <script src="calendar.js"></script>
</body>

</html>