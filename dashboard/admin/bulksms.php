<?php
include('header.php');
?>

 <!-- Extract Email IDs from Database -->
      <?php
      // Database connection
      include 'connection.php';
      
      // Fetch email IDs and usernames from newusr table
        $email_query = "SELECT email, uname FROM newusr";
        $result = $con->query($email_query);
        $emails = [];
        $names = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $emails[] = $row['email'];
                $names[] = $row['uname'];
            }
        }
              
      ?>

    <!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-4 text-gray-800">Bulk SMS</h1>
  <div class="element">
    <div class="element-main">

      <!-- SMS Form -->
      <form id="bulkSmsForm" method="post">
        <div class="form-group">
          <label for="smsTitle">SMS Title (Mail Header):</label>
          <input type="text" class="form-control" id="smsTitle" name="smsTitle" required>
        </div>
        <div class="form-group">
          <label for="smsDescription">SMS Description (Body):</label>
          <textarea class="form-control" id="smsDescription" name="smsDescription" rows="5" required></textarea>
        </div>
        <input type="hidden" name="emails" id="emails" value="<?php echo implode(',', $emails); ?>">
        <input type="hidden" name="names" id="names" value="<?php echo implode(',', $names); ?>">
        <button type="submit" class="btn btn-primary">Send SMS</button>
      </form>

      <!-- Progress Animation -->
      <div id="progressAnimation" style="display: none;">
        <p>Sending emails, please wait...</p>
        <div class="spinner-border text-primary" role="status">
          <span class="sr-only">Loading...</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#bulkSmsForm').submit(function(event) {
        event.preventDefault(); // Prevent the form from submitting the traditional way

        // Show the progress animation
        $('#progressAnimation').show();

        // Get form data
        var formData = $(this).serialize();

        // Send the emails via AJAX
        $.ajax({
            url: 'send_bulk_sms.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                // Hide the progress animation
                $('#progressAnimation').hide();

                // Show an alert message
                alert('All emails have been sent successfully.');
                // Redirect to bulksms.php
                window.location.href = 'bulksms.php';
            },
            error: function() {
                // Hide the progress animation
                $('#progressAnimation').hide();

                // Show an alert message
                alert('There was an error sending the emails. Please try again.');
            }
        });
    });
});
</script>



<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<?php include('footer.php') ?>