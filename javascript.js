//Abort Edit Button

document.addEventListener("DOMContentLoaded",function(){

    const CancelBtn=document.querySelector("#cancel-btn");

    CancelBtn.addEventListener('click',function(){

        const userConfirmed = confirm("Are you sure you want to cancel the edit?");

        if(userConfirmed==true){
            window.location.href= "/LABORATORY SAMPLE TRACKER/index.php";
        }
    });
});

//Delete Sample Button


document.addEventListener("DOMContentLoaded",function(){
    const DeleteBtns=document.querySelectorAll('.delete-btn');

    DeleteBtns. forEach(function(DeleteBtn){

        DeleteBtn.addEventListener('click',function(){

            const sampleId=this.getAttribute('data-id');

            const userConfirmed = confirm("Are you sure you want to delete sample #" + sampleId + "?");

            if(userConfirmed==true){

                window.location.href= "/LABORATORY SAMPLE TRACKER/delete.php?id=" + sampleId;
            }

        });
        
    });
});

