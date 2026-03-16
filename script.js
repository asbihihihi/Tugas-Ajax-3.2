$(document).ready(function(){

    $("#send").click(function(){
    
    let pesan = $("#msg").val();
    
    $.ajax({
    
    url: "api.php",
    type: "POST",
    data: {pesan: pesan},
    dataType: "json",
    
    success: function(response){
    
    $("#data").append(
    "<div class='message'><b>Server:</b> "+response.reply+"</div>"
    );
    
    $("#msg").val("");
    
    },
    
    error: function(){
    alert("Server error");
    }
    
    });
    
    });
    
    });