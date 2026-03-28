$(document).ready(function(){
    $('.size-color').select2();
    $(document).on("click", "#remove-post-key", function () {
    
        var postId = $(this).data("value");  // Get correct category ID
        $("#remove-val").val(postId); // Set it inside the modal
    });
})