<?php include'header.php' ?>



      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
            <div class="card mb-4">
                 <div class="card-header">All Transactions</div>
                
                <div class="p-4">
                
              <form action="#" method="post" class="row" id="optionForm">
            <!-- First Column: User ID -->
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="usr_id">User ID</label>
                    <input type="text" class="form-control" id="usr_id" name="usr_id" value="<?php echo $_SESSION['usr_id']; ?>" readonly>
                </div>
            </div>

            
            <!-- From Date -->
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="from_date">From Date</label>
                        <input type="date" class="form-control" id="from_date" name="from_date">
                    </div>
                </div>
            
                <!-- To Date -->
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="to_date">To Date</label>
                        <input type="date" class="form-control" id="to_date" name="to_date">
                    </div>
                </div>
    
    
    
            <!-- Second Column: Select Option -->
            <div class="col-sm-3">
                <div class="form-group text-black">
                    <label for="option">Select Option</label>
                    <select class="form-select form-select text-black" id="option" name="option">
                        <option value="">--Select an Option--</option>
                        <option value="collection">Collection</option>

                         <option value="payout">Express Payout</option>

                        
                        <!--<option value="payingv2">Payin V2</option>-->
                    </select>
                </div>
              </div>
              
              
              
                 
            <!-- Submit Button -->
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
        
           <!-- Tables will be dynamically loaded here -->
        <div id="tableContainer" class="table-responsive mt-4">
            
            
        </div>
        
        </div>
    
   </div>
            
        </div>
        
<?php include'footer.php' ?>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Handle form submission
    $('#optionForm').submit(function(event) {
        event.preventDefault(); // Prevent default form submission

        var selectedOption = $('#option').val();
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();

        console.log('Form submitted with:', { option: selectedOption, from_date: fromDate, to_date: toDate }); // Debugging

        if (selectedOption) {
            $('#loadingOverlay').show(); // Show the loading overlay

            $.ajax({
                url: 'all_txn_page.php', // PHP file to handle the request
                type: 'POST',
                data: {
                    option: selectedOption,
                    from_date: fromDate,
                    to_date: toDate
                },
                success: function(data) {
                    $('#tableContainer').html(data); // Load the response into the tableContainer
                    $('#loadingOverlay').hide(); // Hide the loading overlay
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error); // Debugging
                    $('#tableContainer').html('<p>An error occurred while loading the data.</p>');
                    $('#loadingOverlay').hide(); // Hide the loading overlay
                }
            });
        } else {
            $('#tableContainer').html('<p>Please select an option.</p>');
        }
    });
});

</script>
