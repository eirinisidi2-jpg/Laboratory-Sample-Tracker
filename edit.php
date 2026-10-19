<?php
session_start();

require_once'db/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit();
}



if(!isset($_GET['id'])){
    die("Δεν υπάρχει το δείγμα");
}
else{
    $id=$_GET['id'];

    $sql="SELECT * FROM samples WHERE id=:id";
    $stmt=$conn->prepare($sql);
    $stmt->bindParam(':id',$id);
    $stmt->execute();
    $sample=$stmt->fetch();
}

include_once 'includes/header.php';
?>
<div class=" m-5">
    <h2 class="text-center mb-2">Edit Sample</h2>
    <div class="container-form">
        <form action="update.php" method="POST">
        
            <input type="hidden" name="id" value="<?php echo $sample['id']; ?>">

            <div class="mb-3 container">
                <label for="">Patient Name:</label>
                <input type="text" name="patient_name" value="<?php echo htmlspecialchars($sample['patient_name']); ?>" required>
            </div>

            <div class="mb-3 container">
                <label for="">Sample Type:</label>
                <input type="text" name="sample_type" class="form-control" value="<?php echo htmlspecialchars($sample['sample_type']); ?>" required>
            </div>

            <div class="mb-3 container">
                <label for="">Collection Date:</label>
                <input type="date" name="collection_date" class="form-control" value="<?php echo htmlspecialchars($sample['collection_date']); ?>" required>
            </div>

            <div class="mb-3 container">
                <label for="">Status:</label>
                <input type="text" name="status" class="form-control" value="<?php echo htmlspecialchars($sample['status']); ?>" required>
            </div>
            <div class="submit">
                <button type="submit" name="submit_update" class="btn-enter">Αποθήκευση Αλλαγών</button>
                <button type="button" id="cancel-btn" class="btn-enter">Ακύρωση</button>
            </div>
        </form>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
