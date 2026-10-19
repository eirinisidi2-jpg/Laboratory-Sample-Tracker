<?php 
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once "db/config.php"; ?>
<?php require_once "view.php"; ?>
<?php  include_once "includes/header.php"; ?>

<main>      
    <h3>Welcome <?php echo $_SESSION['username']; ?>!</h3>
    <hr>
    <div class="flex-row justify-center align-center mb-2 mr-1">
        <h2 >Enter Sample Details</h2>
    </div>
    <div class="container-form ">
        <form action="insert.php" method="POST" class="d-grid grid-50 text-center">
            <div class="container">
                <label for="">Patient Name</label>
                <input type="text" name="patient_name" placeholder="Enter patient name">
            </div>
            <div class="container">
                <label for="">Sample Type</label>
                <input type="text" name="sample_type" placeholder="Enter sample type">
            </div>
            <div class="container">
                <label for="">Collection Date</label>
                <input type="date" name="collection_date">
            </div>
            <div class="container">
                <label>Status</label>
                <select name="status" required>
                    <option value="" disabled selected>status...</option>
                    <option value="received">received</option>
                    <option value="proccesing">proccesing</option>
                    <option value="complete">complete</option>
                </select>
            </div>
            <div class="submit">
                <input type="submit" value="Enter" class="btn-enter">
            </div>
        </form>
    </div>
    <br>
    <div class="flex-row justify-center align-center mb-2 mr-1">
        <h2>Sample Details</h2>
    </div>
    <div class="container-table ">
        <table>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Sample Type</th>
                    <th>Collection Date</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
                <?php
                $counter=1;
                foreach ($samples as $sample){?>
                <tr>
                    <td><?php echo $counter; ?></td>
                    <td><?php echo $sample['patient_name']; ?></td>
                    <td><?php echo $sample['sample_type']; ?></td>
                    <td><?php echo $sample['collection_date']; ?></td>
                    <td><?php echo $sample['status']; ?></td>
                    <td><?php echo($sample['username'] ?? 'Unknown') ?></td>
                    <td>
                        <a class="delete-btn" data-id="<?php echo $sample['id']; ?>" href="javascript:void(0);">Delete</a>
                        <span>/</span>
                        <a href="/LABORATORY SAMPLE TRACKER/edit.php?id=<?php echo $sample['id'];?>">Edit</a>
                    </td>
                </tr>
                <?php $counter++;
                } ?>
        </table> 
    </div>    
</main>
<?php include_once "includes/footer.php"; ?>
