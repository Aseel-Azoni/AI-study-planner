$(document).ready(function(){

  console.log("JS WORKING");

  // تحميل المواد
  $.ajax({
    url: "http://localhost/AI_study_planner/Backend/get_subjects.php",
    success: function(data){
      $("#subject").html(data);
    }
  });

  // إضافة مهمة
  $("#addBtn").click(function(){
    console.log("ADD CLICKED");

    let subject = $("#subject").val();
    let type = $("#type").val();
    let date = $("#date").val();

    $.ajax({
      url: "http://localhost/AI_study_planner/Backend/add_task.php",
      method: "POST",
      data: {
        subject: subject,
        type: type,
        date: date
      },
      success: function(res){
        alert(res);
      }
    });
  });

  // 🔥 هذا أهم جزء (AI)
  $("#generate").click(function(){
    console.log("GENERATE CLICKED");

    $.ajax({
      url: "http://localhost/AI_study_planner/Backend/ai.php",
      method: "GET",
      success: function(res){
        $("#result").html(res);
      },
      error: function(){
        alert("Error generating plan");
      }
    });

  });

});