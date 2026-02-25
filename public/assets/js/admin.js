$(document).ready(function() {

    // CREATE PLAN
    $('#createPlanForm').submit(function(e){
        e.preventDefault();

        let form = $(this);
        let button = form.find("button");

        button.prop("disabled", true).text("Processing...");

        $.ajax({
            url: '/test/public/admin/plans/add',
            type: 'POST',
            data: form.serialize(),
            success: function(response){
                if(response.trim() === "success"){
                    alert("Plan added successfully!");
                    form.trigger("reset");

                    setTimeout(function(){
                        window.location.href = "/test/public/admin/plans";
                    }, 1000);

                } else {
                    alert(response);
                    button.prop("disabled", false).text("Add Plan");
                }
            },
            error: function(){
                alert("Something went wrong!");
                button.prop("disabled", false).text("Add Plan");
            }
        });
    });


    // EDIT PLAN
    $('#editPlanForm').submit(function(e){
        e.preventDefault();

        let form = $(this);
        let button = form.find("button");

        let id = new URLSearchParams(window.location.search).get('id');

        button.prop("disabled", true).text("Updating...");

        $.ajax({
            url: '/test/public/admin/plans/edit?id=' + id,
            type: 'POST',
            data: form.serialize(),
            success: function(response){
                if(response.trim() === "success"){
                    alert("Plan updated successfully!");

                    setTimeout(function(){
                        window.location.href = "/test/public/admin/plans";
                    }, 1000);

                } else {
                    alert(response);
                    button.prop("disabled", false).text("Update Plan");
                }
            },
            error: function(){
                alert("Update failed!");
                button.prop("disabled", false).text("Update Plan");
            }
        });
    });

   $('.delete-btn').click(function(){

    if(!confirm("Are you sure you want to delete this plan?")) return;

    let button = $(this);
    let planId = button.data('id');
    let row = button.closest('tr');

    $.ajax({
        url: '/test/public/admin/plans/delete',
        type: 'GET',
        data: { id: planId },

        success: function(response){

            row.fadeOut(500, function(){
                $(this).remove();
                updateSerialNumbers();   // 🔥 Renumber after delete
            });
        },

        error: function(){
            alert("Delete failed!");
        }
    });
});


/* 🔥 Function to update serial numbers */
    function updateSerialNumbers(){
        $("table tbody tr").each(function(index){
            $(this).find("td:first").text(index + 1);
        });
    }


    // BACK BUTTON
    $('#backButton').click(function(){
        window.history.back();
    });

});